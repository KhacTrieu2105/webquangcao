<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService)
    {
    }

    public function index(): View
    {
        $cart = $this->cartService->getOrCreateCart();
        $summary = $this->cartService->getSummary($cart);

        return view('client.cart.index', compact('cart', 'summary'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'board_id' => ['required', 'exists:advertising_boards,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $board = AdvertisingBoard::findOrFail($data['board_id']);

        try {
            $this->cartService->addItem($board, $data['start_date'], $data['end_date'], (int) ($data['quantity'] ?? 1));
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        if ($request->expectsJson()) {
            $cart = $this->cartService->getOrCreateCart();
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm vị trí quảng cáo vào giỏ hàng.',
                'count' => $cart->items->count(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Đã thêm vị trí quảng cáo vào giỏ hàng.');
    }

    public function remove(CartItem $item): RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart();
        if ($item->cart_id !== $cart->id) {
            abort(403);
        }
        $item->delete();

        return back()->with('success', 'Đã xóa vị trí khỏi giỏ hàng.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $request->validate(['coupon_code' => ['required', 'string', 'max:50']]);
        $cart = $this->cartService->getOrCreateCart();
        $code = strtoupper(trim($request->coupon_code));
        $coupon = Coupon::where('code', $code)->first();
        $subtotal = (float) $cart->items->sum('total_price');

        if (!$coupon || !$coupon->isValidForAmount($subtotal)) {
            return back()->with('error', 'Mã giảm giá không hợp lệ, đã hết hạn hoặc chưa đạt giá trị tối thiểu.');
        }

        $cart->update(['coupon_code' => $coupon->code]);
        return back()->with('success', "Đã áp dụng mã giảm giá {$coupon->code}.");
    }

    public function removeCoupon(): RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart();
        $cart->update(['coupon_code' => null]);
        return back()->with('success', 'Đã gỡ mã giảm giá.');
    }
}
