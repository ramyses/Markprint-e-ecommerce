<?php

namespace Database\Factories;

use App\Enums\CustomerType;
use App\Enums\QuoteStatus;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Quote>
 */
class QuoteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => 'ORC-'.now()->format('ymd').'-'.Str::upper(Str::random(4)),
            'status' => QuoteStatus::Draft,
            'customer_type' => CustomerType::Person,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('(11) 9####-####'),
            'subtotal_cents' => 3990,
            'total_cents' => 3990,
        ];
    }
}
