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

        if (!empty($filters['lat']) && !empty($filters['lng']) && !empty($filters['radius'])) {
            $query->withinRadius((float) $filters['lat'], (float) $filters['lng'], (float) $filters['radius']);
        }

        return $query->limit(500)->get();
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
