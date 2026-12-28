<?php

namespace App\Models;

use App\Enums\CustomerType;
use App\Support\BrazilianDocument;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'company_name',
        'trade_name',
        'document',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => CustomerType::class,
        ];
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function displayName(): string
    {
        if ($this->type === CustomerType::Company) {
            return $this->trade_name ?: $this->company_name ?: $this->name;
        }

        return $this->name;
    }

    public function formattedDocument(): ?string
    {
        return BrazilianDocument::format($this->document);
    }
}
