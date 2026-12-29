<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_company',
        'customer_address',
        'note',
        'subtotal',
        'service_fee',
        'discount_amount',
        'total_amount',
        'coupon_id',
        'payment_method',
        'payment_status',
        'order_status',
        'hold_expires_at',
        'confirmed_at',
        'cancelled_at',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'service_fee' => 'float',
            'discount_amount' => 'float',
            'total_amount' => 'float',
            'hold_expires_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(AdvertisingAvailability::class);
    }

    public function getOrderStatusLabelAttribute(): string
    {
        return match ($this->order_status) {
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'active' => 'Đang chạy quảng cáo',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'rejected' => 'Bị từ chối',
            default => 'Không xác định',
        };
    }

    public function getOrderStatusBadgeAttribute(): string
    {
        return match ($this->order_status) {
            'pending' => 'warning',
            'confirmed' => 'info',
            'active' => 'primary',
            'completed' => 'success',
            'cancelled', 'rejected' => 'danger',
            default => 'secondary',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'Chưa thanh toán',
            'pending' => 'Đang chờ xác nhận',
            'paid' => 'Đã thanh toán',
            'failed' => 'Thanh toán thất bại',
            'refunded' => 'Đã hoàn tiền',
            default => 'Không xác định',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cod_confirm' => 'Thanh toán khi được xác nhận',
            'bank_transfer' => 'Chuyển khoản ngân hàng',
            'vnpay' => 'Cổng thanh toán VNPay',
            'momo' => 'Ví điện tử MoMo',
            default => $this->payment_method,
        };
    }
}
