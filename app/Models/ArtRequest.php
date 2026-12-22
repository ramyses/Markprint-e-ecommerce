<?php

namespace App\Models;

use App\Enums\ArtRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArtRequest extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'customer_name',
        'customer_email',
        'customer_phone',
        'title',
        'briefing',
        'reference_path',
        'quoted_price_cents',
        'admin_notes',
        'converted_order_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => ArtRequestStatus::class,
            'quoted_price_cents' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function convertedOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'converted_order_id');
    }

    public function formattedQuote(): ?string
    {
        if ($this->quoted_price_cents === null) {
            return null;
        }

        return 'R$ '.number_format($this->quoted_price_cents / 100, 2, ',', '.');
    }
}
