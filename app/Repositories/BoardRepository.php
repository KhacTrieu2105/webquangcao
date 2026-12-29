<?php

namespace App\Repositories;

use App\Models\AdvertisingBoard;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class BoardRepository
{
    public function queryPublic(): Builder
    {
        return AdvertisingBoard::query()
            ->with(['category', 'images', 'seller.sellerProfile'])
            ->publicVisible();
    }

    public function filter(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->applyFilters($this->queryPublic(), $filters);

        $sort = $filters['sort'] ?? 'latest';
        match ($sort) {
            'price_asc' => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'views_desc' => $query->orderByDesc('views_count'),
            default => $query->orderByDesc('is_featured')->orderByDesc('created_at'),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function mapBoards(array $filters): Collection
    {
        $query = $this->applyFilters(
            AdvertisingBoard::query()
                ->with(['category', 'images'])
                ->where('approval_status', 'approved'),
            $filters
        );

        if (!empty($filters['north']) && !empty($filters['south']) && !empty($filters['east']) && !empty($filters['west'])) {
            $query->whereBetween('latitude', [(float) $filters['south'], (float) $filters['north']])
                ->whereBetween('longitude', [(float) $filters['west'], (float) $filters['east']]);
        }

        $useRadius = !empty($filters['lat']) && !empty($filters['lng']) && !empty($filters['radius']);
        $driver = \Illuminate\Support\Facades\DB::getDriverName();

        if ($useRadius && $driver !== 'sqlite') {
            $query->withinRadius((float) $filters['lat'], (float) $filters['lng'], (float) $filters['radius']);
        }

        $results = $query->limit(500)->get();

        if ($useRadius && $driver === 'sqlite') {
            $lat1 = deg2rad((float) $filters['lat']);
            $lng1 = deg2rad((float) $filters['lng']);
            $radius = (float) $filters['radius'];

            $results = $results->filter(function ($board) use ($lat1, $lng1, $radius) {
                $lat2 = deg2rad((float) $board->latitude);
                $lng2 = deg2rad((float) $board->longitude);
                $d = 6371 * acos(min(1.0, cos($lat1) * cos($lat2) * cos($lng2 - $lng1) + sin($lat1) * sin($lat2)));
                $board->distance_km = $d;
                return $d <= $radius;
            })->sortBy('distance_km')->values();
        }

        return $results;
    }

    public function applyFilters(Builder $query, array $filters): Builder
    {
        if (!empty($filters['q'])) {
            $keyword = trim($filters['q']);
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('code', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%")
                    ->orWhere('province', 'like', "%{$keyword}%")
                    ->orWhere('district', 'like', "%{$keyword}%");
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['category_slug'])) {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $filters['category_slug']));
        }

        if (!empty($filters['province'])) {
            $query->where('province', $filters['province']);
        }

        if (!empty($filters['district'])) {
            $query->where('district', $filters['district']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('base_price', '>=', (float) $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('base_price', '<=', (float) $filters['max_price']);
        }

        if (!empty($filters['min_area'])) {
            $query->where('area', '>=', (float) $filters['min_area']);
        }

        if (!empty($filters['direction'])) {
            $query->where('direction', 'like', '%' . $filters['direction'] . '%');
        }

        if (!empty($filters['min_traffic'])) {
            $query->where('traffic_volume', '>=', (int) $filters['min_traffic']);
        }

        return $query;
    }
}
