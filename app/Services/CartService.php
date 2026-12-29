<?php

namespace App\Services;

use App\Models\AdvertisingBoard;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function __construct(protected BoardService $boardService)
    {
    }

    public function getOrCreateCart(): Cart
    {
        $sessionId = session()->getId();

        if (Auth::check()) {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
            if ($guestCart && $guestCart->id !== $cart->id) {
                foreach ($guestCart->items as $item) {
                    $exists = $cart->items()->where('board_id', $item->board_id)
                        ->where('start_date', $item->start_date)
                        ->where('end_date', $item->end_date)
                        ->exists();
                    if (!$exists) {
                        $item->update(['cart_id' => $cart->id]);
                    }
                }
                if ($guestCart->coupon_code && !$cart->coupon_code) {
                    $cart->update(['coupon_code' => $guestCart->coupon_code]);
                }
                $guestCart->delete();
            }
            return $cart->load(['items.board.images', 'items.board.category']);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId])
            ->load(['items.board.images', 'items.board.category']);
    }

    public function addItem(AdvertisingBoard $board, string $startDate, string $endDate, int $quantity = 1): CartItem
    {
        if (!$this->boardService->isDateRangeAvailable($board->id, $startDate, $endDate)) {
            throw new \RuntimeException('Vị trí quảng cáo đã có lịch đặt hoặc giữ chỗ trong khoảng thời gian này.');
        }

        $pricing = $this->boardService->calculateRentalPrice($board, $startDate, $endDate);
        if ($pricing['days'] < $board->minimum_rental_days) {
            throw new \RuntimeException("Thời gian thuê tối thiểu của biển này là {$board->minimum_rental_days} ngày.");
        }

        $cart = $this->getOrCreateCart();

        $existing = $cart->items()
            ->where('board_id', $board->id)
            ->first();

        if ($existing) {
            $existing->update([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'quantity' => $quantity,
                'unit_price' => $pricing['daily_rate'],
                'total_price' => $pricing['subtotal'] * $quantity,
            ]);
            return $existing;
        }

        return $cart->items()->create([
            'board_id' => $board->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'quantity' => $quantity,
            'unit_price' => $pricing['daily_rate'],
            'total_price' => $pricing['subtotal'] * $quantity,
        ]);
    }

    public function getSummary(Cart $cart): array
    {
        $cart->loadMissing(['items.board.images']);
        $subtotal = (float) $cart->items->sum('total_price');
        $serviceFeeRate = (float) Setting::getValue('service_fee_percent', 5);
        $serviceFee = round($subtotal * ($serviceFeeRate / 100), 0);

        $discount = 0;
        $coupon = null;
        if ($cart->coupon_code) {
            $coupon = Coupon::where('code', $cart->coupon_code)->first();
            if ($coupon && $coupon->isValidForAmount($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                $cart->update(['coupon_code' => null]);
                $coupon = null;
            }
        }

        $total = max(0, $subtotal + $serviceFee - $discount);

        return [
            'subtotal' => $subtotal,
            'service_fee' => $serviceFee,
            'service_fee_rate' => $serviceFeeRate,
            'discount' => $discount,
            'coupon' => $coupon,
            'total' => $total,
            'count' => $cart->items->count(),
        ];
    }
}
