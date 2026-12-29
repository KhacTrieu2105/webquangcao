<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'board_id', 'start_date', 'end_date', 'quantity', 'unit_price', 'total_price'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'unit_price' => 'float',
            'total_price' => 'float',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(AdvertisingBoard::class, 'board_id');
    }
}
