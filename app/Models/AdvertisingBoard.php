<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdvertisingBoard extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'slug',
        'code',
        'description',
        'address',
        'province',
        'district',
        'ward',
        'latitude',
        'longitude',
        'width',
        'height',
        'area',
        'direction',
        'traffic_volume',
        'lighting',
        'installation_position',
        'base_price',
        'price_unit',
        'minimum_rental_days',
        'status',
        'approval_status',
        'rejection_reason',
        'is_featured',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'width' => 'float',
            'height' => 'float',
            'area' => 'float',
            'base_price' => 'float',
            'is_featured' => 'boolean',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(AdvertisingImage::class, 'board_id')->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(AdvertisingPrice::class, 'board_id');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(AdvertisingAvailability::class, 'board_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'board_id')->where('is_approved', true)->latest();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'board_id');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approval_status', 'approved');
    }

    public function scopePublicVisible(Builder $query): Builder
    {
        return $query->where('approval_status', 'approved')->where('status', '!=', 'inactive');
    }

    public function scopeWithinRadius(Builder $query, float $lat, float $lng, float $radiusKm): Builder
    {
        $haversine = "(6371 * acos(least(1.0, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))))";
        return $query->selectRaw("advertising_boards.*, {$haversine} AS distance_km", [$lat, $lng, $lat])
            ->having('distance_km', '<=', $radiusKm)
            ->orderBy('distance_km');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $img = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        if ($img) {
            return str_starts_with($img->image_path, 'http') ? $img->image_path : asset('storage/' . $img->image_path);
        }
        return asset('images/board-placeholder.svg');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'available' => 'Đang còn vị trí',
            'booked' => 'Đã được đặt',
            'pending' => 'Đang chờ xác nhận',
            'inactive' => 'Ngừng kinh doanh',
            default => 'Không xác định',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'available' => 'success',
            'booked' => 'danger',
            'pending' => 'warning',
            'inactive' => 'secondary',
            default => 'secondary',
        };
    }

    public function getPriceUnitLabelAttribute(): string
    {
        return match ($this->price_unit) {
            'day' => 'ngày',
            'week' => 'tuần',
            'month' => 'tháng',
            'year' => 'năm',
            default => 'tháng',
        };
    }

    public function getDailyPriceAttribute(): float
    {
        return match ($this->price_unit) {
            'day' => $this->base_price,
            'week' => $this->base_price / 7,
            'month' => $this->base_price / 30,
            'year' => $this->base_price / 365,
            default => $this->base_price / 30,
        };
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) ($this->reviews()->avg('rating') ?? 0), 1);
    }
}
