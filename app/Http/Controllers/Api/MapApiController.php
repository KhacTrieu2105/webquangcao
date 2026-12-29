<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdvertisingBoard;
use App\Repositories\BoardRepository;
use App\Services\BoardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapApiController extends Controller
{
    public function __construct(
        protected BoardRepository $boards,
        protected BoardService $boardService
    ) {
    }

    public function mapBoards(Request $request): JsonResponse
    {
        $filters = $request->only([
            'q', 'category_id', 'province', 'district', 'status',
            'min_price', 'max_price', 'lat', 'lng', 'radius',
            'north', 'south', 'east', 'west',
        ]);

        $items = $this->boards->mapBoards($filters)->map(function (AdvertisingBoard $board) {
            return [
                'id' => $board->id,
                'name' => $board->name,
                'slug' => $board->slug,
                'code' => $board->code,
                'address' => $board->address,
                'province' => $board->province,
                'district' => $board->district,
                'latitude' => (float) $board->latitude,
                'longitude' => (float) $board->longitude,
                'width' => (float) $board->width,
                'height' => (float) $board->height,
                'area' => (float) $board->area,
                'base_price' => (float) $board->base_price,
                'price_formatted' => number_format($board->base_price, 0, ',', '.') . 'đ/' . $board->price_unit_label,
                'price_unit' => $board->price_unit_label,
                'status' => $board->status,
                'status_label' => $board->status_label,
                'category_name' => $board->category?->name,
                'image_url' => $board->primary_image_url,
                'detail_url' => route('boards.show', $board->slug),
                'distance_km' => isset($board->distance_km) ? round((float) $board->distance_km, 2) : null,
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $items->count(),
            'data' => $items->values(),
        ]);
    }

    public function checkAvailability(Request $request, AdvertisingBoard $board): JsonResponse
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $available = $this->boardService->isDateRangeAvailable($board->id, $data['start_date'], $data['end_date']);
        $pricing = $this->boardService->calculateRentalPrice($board, $data['start_date'], $data['end_date']);

        return response()->json([
            'available' => $available,
            'minimum_days_met' => $pricing['days'] >= $board->minimum_rental_days,
            'minimum_rental_days' => $board->minimum_rental_days,
            'pricing' => $pricing,
            'message' => $available
                ? 'Vị trí còn trống trong khoảng thời gian này.'
                : 'Vị trí đã có lịch đặt hoặc giữ chỗ trong khoảng thời gian này.',
        ]);
    }

    public function districts(Request $request): JsonResponse
    {
        $province = $request->query('province');
        $districts = AdvertisingBoard::query()
            ->where('approval_status', 'approved')
            ->when($province, fn ($q) => $q->where('province', $province))
            ->distinct()
            ->orderBy('district')
            ->pluck('district');

        return response()->json(['data' => $districts]);
    }
}
