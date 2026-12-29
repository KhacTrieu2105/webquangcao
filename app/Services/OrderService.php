<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AdvertisingAvailability;
use App\Models\Cart;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\SellerTransaction;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        protected BoardService $boardService,
        protected CartService $cartService
    ) {
    }

    public function createOrderFromCart(User $user, Cart $cart, array $customerData): Order
    {
        $cart->load(['items.board']);
        if ($cart->items->isEmpty()) {
            throw new \RuntimeException('Giỏ hàng của bạn đang trống.');
        }

        return DB::transaction(function () use ($user, $cart, $customerData) {
            $this->boardService->releaseExpiredHolds();

            foreach ($cart->items as $item) {
                $available = $this->boardService->isDateRangeAvailable(
                    $item->board_id,
                    $item->start_date->format('Y-m-d'),
                    $item->end_date->format('Y-m-d')
                );
                if (!$available) {
                    throw new \RuntimeException("Biển \"{$item->board->name}\" đã được đặt trong khoảng thời gian đã chọn.");
                }
            }

            $summary = $this->cartService->getSummary($cart);
            $commissionRate = (float) Setting::getValue('commission_rate', 10);
            $holdMinutes = (int) Setting::getValue('order_hold_minutes', 30);

            $order = Order::create([
                'order_code' => 'ADM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'customer_name' => $customerData['customer_name'],
                'customer_email' => $customerData['customer_email'],
                'customer_phone' => $customerData['customer_phone'],
                'customer_company' => $customerData['customer_company'] ?? null,
                'customer_address' => $customerData['customer_address'],
                'note' => $customerData['note'] ?? null,
                'subtotal' => $summary['subtotal'],
                'service_fee' => $summary['service_fee'],
                'discount_amount' => $summary['discount'],
                'total_amount' => $summary['total'],
                'coupon_id' => $summary['coupon']?->id,
                'payment_method' => $customerData['payment_method'],
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'hold_expires_at' => now()->addMinutes($holdMinutes),
            ]);

            foreach ($cart->items as $item) {
                $days = max(1, Carbon::parse($item->start_date)->diffInDays(Carbon::parse($item->end_date)) + 1);
                $commissionAmount = round($item->total_price * ($commissionRate / 100), 0);
                $sellerEarning = $item->total_price - $commissionAmount;

                $order->items()->create([
                    'board_id' => $item->board_id,
                    'seller_id' => $item->board->seller_id,
                    'board_name' => $item->board->name,
                    'board_code' => $item->board->code,
                    'start_date' => $item->start_date,
                    'end_date' => $item->end_date,
                    'rental_days' => $days,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->total_price,
                    'commission_rate' => $commissionRate,
                    'commission_amount' => $commissionAmount,
                    'seller_earning' => $sellerEarning,
                    'item_status' => 'pending',
                ]);

                AdvertisingAvailability::create([
                    'board_id' => $item->board_id,
                    'start_date' => $item->start_date,
                    'end_date' => $item->end_date,
                    'status' => 'held',
                    'order_id' => $order->id,
                    'note' => "Giữ chỗ cho đơn {$order->order_code}",
                    'expires_at' => $order->hold_expires_at,
                ]);
            }

            if ($summary['coupon']) {
                $summary['coupon']->increment('used_count');
                CouponUsage::create([
                    'coupon_id' => $summary['coupon']->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'discount_amount' => $summary['discount'],
                    'used_at' => now(),
                ]);
            }

            $cart->items()->delete();
            $cart->update(['coupon_code' => null]);

            ActivityLog::record('order.created', "Tạo đơn hàng {$order->order_code}", $order);

            return $order->load('items.board');
        });
    }

    public function confirmOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order->update([
                'order_status' => 'confirmed',
                'confirmed_at' => now(),
                'hold_expires_at' => null,
            ]);

            $order->items()->update(['item_status' => 'confirmed']);

            AdvertisingAvailability::where('order_id', $order->id)->update([
                'status' => 'booked',
                'expires_at' => null,
            ]);

            foreach ($order->items as $item) {
                $item->board?->update(['status' => 'booked']);
            }
        });
    }

    public function markPaidAndCompleteConfirm(Order $order, string $transactionCode, string $method, array $gatewayResponse = []): void
    {
        DB::transaction(function () use ($order, $transactionCode, $method, $gatewayResponse) {
            $order->payments()->create([
                'transaction_code' => $transactionCode,
                'payment_method' => $method,
                'amount' => $order->total_amount,
                'status' => 'completed',
                'gateway_response' => $gatewayResponse,
                'paid_at' => now(),
            ]);

            $order->update([
                'payment_status' => 'paid',
                'order_status' => $order->order_status === 'pending' ? 'confirmed' : $order->order_status,
                'confirmed_at' => $order->confirmed_at ?? now(),
                'hold_expires_at' => null,
            ]);

            $order->items()->where('item_status', 'pending')->update(['item_status' => 'confirmed']);

            AdvertisingAvailability::where('order_id', $order->id)->update([
                'status' => 'booked',
                'expires_at' => null,
            ]);

            foreach ($order->items as $item) {
                $item->board?->update(['status' => 'booked']);

                $existsTx = SellerTransaction::where('order_item_id', $item->id)->where('type', 'earning')->exists();
                if (!$existsTx) {
                    SellerTransaction::create([
                        'seller_id' => $item->seller_id,
                        'order_id' => $order->id,
                        'order_item_id' => $item->id,
                        'type' => 'earning',
                        'amount' => $item->seller_earning,
                        'status' => 'completed',
                        'description' => "Doanh thu đơn {$order->order_code} - {$item->board_name}",
                    ]);
                }
            }
        });
    }

    public function cancelOrder(Order $order, string $reason = 'Khách hàng hủy đơn'): void
    {
        DB::transaction(function () use ($order, $reason) {
            $order->update([
                'order_status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => $reason,
            ]);

            $order->items()->update(['item_status' => 'cancelled']);

            AdvertisingAvailability::where('order_id', $order->id)->delete();

            foreach ($order->items as $item) {
                if ($item->board && $item->board->status === 'booked') {
                    $hasOtherBookings = AdvertisingAvailability::where('board_id', $item->board_id)
                        ->where('end_date', '>=', now()->toDateString())
                        ->exists();
                    if (!$hasOtherBookings) {
                        $item->board->update(['status' => 'available']);
                    }
                }
            }

            ActivityLog::record('order.cancelled', "Hủy đơn hàng {$order->order_code}: {$reason}", $order);
        });
    }
}
