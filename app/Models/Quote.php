<?php

namespace App\Models;

use App\Enums\CustomerType;
use App\Enums\QuoteStatus;
use App\Support\BrazilianDocument;
use Database\Factories\QuoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    /** @use HasFactory<QuoteFactory> */
    use HasFactory;

    protected $fillable = [
        'number',
        'customer_id',
        'user_id',
        'status',
        'customer_type',
        'customer_name',
        'customer_email',
        'customer_phone',
        'company_name',
        'trade_name',
        'document',
        'subtotal_cents',
        'total_cents',
        'notes',
        'converted_order_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => QuoteStatus::class,
            'customer_type' => CustomerType::class,
            'subtotal_cents' => 'integer',
            'total_cents' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function convertedOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'converted_order_id');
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
}
