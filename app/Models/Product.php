<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'type',
        'short_description',
        'description',
        'price_cents',
        'compare_at_cents',
        'stock',
        'track_stock',
        'allows_artwork_upload',
        'allows_custom_text',
        'is_active',
        'is_featured',
        'thumbnail_path',
    ];

    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'compare_at_cents' => 'integer',
            'stock' => 'integer',
            'track_stock' => 'boolean',
            'allows_artwork_upload' => 'boolean',
            'allows_custom_text' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function options(): HasMany
    {
        return $this->hasMany(ProductOption::class)->orderBy('sort_order');
    }

    public function formattedPrice(): string
    {
        return 'R$ '.number_format($this->price_cents / 100, 2, ',', '.');
    }

    public function formattedCompareAtPrice(): ?string
    {
        if ($this->compare_at_cents === null) {
            return null;
        }

        return 'R$ '.number_format($this->compare_at_cents / 100, 2, ',', '.');
    }

    public function isOnPromotion(): bool
    {
        return $this->compare_at_cents !== null
            && $this->compare_at_cents > $this->price_cents;
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeOnPromotion(Builder $query): Builder
    {
        return $query
            ->whereNotNull('compare_at_cents')
            ->whereColumn('compare_at_cents', '>', 'price_cents');
    }

    public function isInStock(): bool
    {
        if (! $this->track_stock) {
            return true;
        }

        return $this->stock > 0;
    }
}
