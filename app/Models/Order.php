<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'number',
        'user_id',
        'status',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_street',
        'shipping_number',
        'shipping_complement',
        'shipping_district',
        'shipping_city',
        'shipping_state',
        'shipping_postal_code',
        'subtotal_cents',
        'shipping_cents',
        'total_cents',
        'customer_notes',
        'admin_notes',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'subtotal_cents' => 'integer',
            'shipping_cents' => 'integer',
            'total_cents' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function formattedTotal(): string
    {
        return 'R$ '.number_format($this->total_cents / 100, 2, ',', '.');
    }
}
