<?php

namespace App\Services;

use App\Models\AdvertisingAvailability;
use App\Models\AdvertisingBoard;
use App\Models\Order;
use App\Repositories\BoardRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BoardService
{
    public function __construct(protected BoardRepository $boards)
    {
    }

    public function releaseExpiredHolds(): int
    {
        $expiredOrderIds = Order::where('order_status', 'pending')
            ->where('payment_status', 'unpaid')
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<', now())
            ->pluck('id');

        if ($expiredOrderIds->isEmpty()) {
            return 0;
        }

        return DB::transaction(function () use ($expiredOrderIds) {
            Order::whereIn('id', $expiredOrderIds)->update([
                'order_status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => 'Hết thời gian giữ chỗ thanh toán tự động',
            ]);

            return AdvertisingAvailability::whereIn('order_id', $expiredOrderIds)
                ->where('status', 'held')
                ->delete();
        });
    }

    public function isDateRangeAvailable(int $boardId, string $startDate, string $endDate, ?int $ignoreOrderId = null): bool
    {
        $this->releaseExpiredHolds();

        $board = AdvertisingBoard::find($boardId);
        if (!$board || $board->approval_status !== 'approved' || $board->status === 'inactive') {
            return false;
        }

        $query = AdvertisingAvailability::where('board_id', $boardId)
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where('start_date', '<=', $endDate)
                    ->where('end_date', '>=', $startDate);
            });

        if ($ignoreOrderId) {
            $query->where(function ($q) use ($ignoreOrderId) {
                $q->whereNull('order_id')->orWhere('order_id', '!=', $ignoreOrderId);
            });
        }

        return !$query->exists();
    }

    public function calculateRentalPrice(AdvertisingBoard $board, string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();
        $days = max(1, $start->diffInDays($end) + 1);

        $dailyRate = $board->daily_price;
        $subtotal = round($dailyRate * $days, 0);

        $package = $board->prices()
            ->where('is_active', true)
            ->where('duration_days', '<=', $days)
            ->orderByDesc('duration_days')
            ->first();

        if ($package && $package->discount_percent > 0) {
            $subtotal = round($subtotal * (1 - $package->discount_percent / 100), 0);
        }

        return [
            'days' => $days,
            'daily_rate' => round($dailyRate, 0),
            'subtotal' => $subtotal,
        ];
    }

    public function getProvinces(): array
    {
        return AdvertisingBoard::query()
            ->where('approval_status', 'approved')
            ->distinct()
            ->orderBy('province')
            ->pluck('province')
            ->toArray();
    }
}
