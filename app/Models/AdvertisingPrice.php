<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdvertisingPrice extends Model
{
    protected $fillable = ['board_id', 'name', 'duration_days', 'price', 'discount_percent', 'is_active'];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'discount_percent' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(AdvertisingBoard::class, 'board_id');
    }
}
