<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService,
        protected PaymentService $paymentService
    ) {
    }

    public function index(): View|RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $summary = $this->cartService->getSummary($cart);
        $user = Auth::user();

        return view('client.checkout.index', compact('cart', 'summary', 'user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_company' => ['nullable', 'string', 'max:255'],
            'customer_address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cod_confirm,bank_transfer,vnpay,momo'],
        ]);

        $cart = $this->cartService->getOrCreateCart();

        try {
            $order = $this->orderService->createOrderFromCart(Auth::user(), $cart, $data);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($order->payment_method === 'vnpay') {
            if ($this->paymentService->isVnpayConfigured()) {
                return redirect()->away($this->paymentService->buildVnpayUrl($order));
            }
            return redirect()->route('checkout.gateway', $order);
        }

        if ($order->payment_method === 'momo') {
            if ($this->paymentService->isMomoConfigured()) {
                $payUrl = $this->paymentService->createMomoPaymentUrl($order);
                if ($payUrl) {
                    return redirect()->away($payUrl);
                }
            }
            return redirect()->route('checkout.gateway', $order);
        }

        return redirect()->route('checkout.success', $order->order_code);
    }

    public function gateway(Order $order): View|RedirectResponse
    {
        $this->authorize('view', $order);

        if (!in_array($order->payment_method, ['vnpay', 'momo'], true) || $order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->order_code);
        }

        return view('client.checkout.gateway', compact('order'));
    }

    public function success(string $orderCode): View
    {
        $order = Order::with('items.board')
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('client.checkout.success', compact('order'));
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('view', $order);

        $request->validate([
            'proof_image' => ['required', 'image', 'max:4096'],
            'transaction_code' => ['nullable', 'string', 'max:100'],
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        $order->payments()->create([
            'transaction_code' => $request->transaction_code ?: ('BANK-' . $order->order_code . '-' . time()),
            'payment_method' => 'bank_transfer',
            'amount' => $order->total_amount,
            'status' => 'pending',
            'proof_image' => $path,
        ]);

        $order->update(['payment_status' => 'pending']);

        return back()->with('success', 'Đã tải lên chứng từ thanh toán. Quản trị viên sẽ xác nhận trong thời gian sớm nhất.');
    }

    public function simulateGatewayPaid(Order $order): RedirectResponse
    {
        $this->authorize('view', $order);
        if (!in_array($order->payment_method, ['vnpay', 'momo'], true) || $order->payment_status === 'paid') {
            return back()->with('error', 'Không thể thực hiện thao tác này.');
        }

        $this->orderService->markPaidAndCompleteConfirm(
            $order,
            strtoupper($order->payment_method) . '-SANDBOX-' . time(),
            $order->payment_method,
            ['mode' => 'sandbox_fallback']
        );

        return redirect()->route('account.orders.show', $order)->with('success', 'Thanh toán Sandbox thành công! Đơn hàng đã được xác nhận.');
    }

    public function vnpayCallback(Request $request): RedirectResponse
    {
        $orderCode = $request->query('vnp_TxnRef');
        $order = Order::where('order_code', $orderCode)->firstOrFail();

        if ($this->paymentService->verifyVnpayCallback($request->all())) {
            $this->orderService->markPaidAndCompleteConfirm(
                $order,
                $request->query('vnp_TransactionNo', 'VNPAY-' . time()),
                'vnpay',
                $request->all()
            );
            return redirect()->route('checkout.success', $order->order_code)->with('success', 'Thanh toán VNPay thành công!');
        }

        $order->update(['payment_status' => 'failed']);
        return redirect()->route('account.orders.show', $order)->with('error', 'Thanh toán VNPay không thành công hoặc chữ ký không hợp lệ.');
    }

    public function momoCallback(Request $request): RedirectResponse
    {
        $orderIdRaw = $request->input('orderId', '');
        $orderCode = explode('-', $orderIdRaw)[0] ?? '';
        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            return redirect()->route('account.orders')->with('error', 'Không tìm thấy đơn hàng.');
        }

        if ($this->paymentService->verifyMomoCallback($request->all())) {
            $this->orderService->markPaidAndCompleteConfirm(
                $order,
                (string) $request->input('transId', 'MOMO-' . time()),
                'momo',
                $request->all()
            );
            return redirect()->route('checkout.success', $order->order_code)->with('success', 'Thanh toán MoMo thành công!');
        }

        return redirect()->route('account.orders.show', $order)->with('error', 'Thanh toán MoMo chưa hoàn tất.');
    }
}
