<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with('user')
            ->when($request->q, fn ($q) => $q->where('order_code', 'like', '%' . $request->q . '%')->orWhere('customer_name', 'like', '%' . $request->q . '%'))
            ->when($request->order_status, fn ($q) => $q->where('order_status', $request->order_status))
            ->when($request->payment_status, fn ($q) => $q->where('payment_status', $request->payment_status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.board', 'payments', 'coupon']);
        return view('admin.orders.show', compact('order'));
    }

    public function invoice(Order $order): View
    {
        $order->load(['user', 'items.board', 'payments']);
        return view('admin.orders.invoice', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $data = $request->validate([
            'order_status' => ['required', 'in:pending,confirmed,active,completed,cancelled,rejected'],
        ]);

        if ($data['order_status'] === 'confirmed') {
            $orderService->confirmOrder($order);
        } elseif ($data['order_status'] === 'cancelled') {
            $orderService->cancelOrder($order, 'Admin hủy đơn');
        } else {
            $order->update(['order_status' => $data['order_status']]);
            $order->items()->update(['item_status' => $data['order_status']]);
        }

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }

    public function markPaid(Order $order, OrderService $orderService): RedirectResponse
    {
        $orderService->markPaidAndCompleteConfirm(
            $order,
            'ADM-MANUAL-' . time(),
            $order->payment_method,
            ['verified_by' => auth()->id()]
        );
        return back()->with('success', 'Đã xác nhận thanh toán cho đơn hàng.');
    }

    public function payments(): View
    {
        $payments = Payment::with('order.user')->latest()->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }
}
