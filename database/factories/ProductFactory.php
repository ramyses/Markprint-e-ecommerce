<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####')),
            'type' => 'simple',
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'price_cents' => fake()->numberBetween(1500, 12000),
            'stock' => fake()->numberBetween(0, 50),
            'track_stock' => true,
            'allows_artwork_upload' => true,
            'allows_custom_text' => true,
            'is_active' => true,
            'is_featured' => false,
        ];
    }
}
