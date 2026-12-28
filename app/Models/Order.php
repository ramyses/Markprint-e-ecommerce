<?php

namespace App\Models;

use App\Enums\CustomerType;
use App\Enums\FulfillmentType;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Support\BrazilianDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'number',
        'user_id',
        'customer_id',
        'customer_type',
        'status',
        'source',
        'fulfillment',
        'payment_method',
        'paid_at',
        'customer_name',
        'customer_email',
        'customer_phone',
        'company_name',
        'trade_name',
        'document',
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

    protected $attributes = [
        'source' => 'online',
        'fulfillment' => 'shipping',
        'customer_type' => 'person',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'source' => OrderSource::class,
            'fulfillment' => FulfillmentType::class,
            'payment_method' => PaymentMethod::class,
            'customer_type' => CustomerType::class,
            'subtotal_cents' => 'integer',
            'shipping_cents' => 'integer',
            'total_cents' => 'integer',
            'paid_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function quote(): HasOne
    {
        return $this->hasOne(Quote::class, 'converted_order_id');
    }

    public function formattedTotal(): string
    {
        return 'R$ '.number_format($this->total_cents / 100, 2, ',', '.');
    }

    public function displayCustomer(): string
    {
        if ($this->customer_type === CustomerType::Company) {
            return $this->trade_name ?: $this->company_name ?: $this->customer_name;
        }

        return $this->customer_name;
    }

    public function formattedDocument(): ?string
    {
        return BrazilianDocument::format($this->document);
    }

    public function isPickup(): bool
    {
        return $this->fulfillment === FulfillmentType::Pickup;
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }
}
