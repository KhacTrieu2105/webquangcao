<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'board_id',
        'seller_id',
        'board_name',
        'board_code',
        'start_date',
        'end_date',
        'rental_days',
        'unit_price',
        'subtotal',
        'commission_rate',
        'commission_amount',
        'seller_earning',
        'item_status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'unit_price' => 'float',
            'subtotal' => 'float',
            'commission_rate' => 'float',
            'commission_amount' => 'float',
            'seller_earning' => 'float',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(AdvertisingBoard::class, 'board_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
