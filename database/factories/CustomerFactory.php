<?php

namespace Database\Factories;

use App\Enums\CustomerType;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => CustomerType::Person,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('(11) 9####-####'),
            'company_name' => null,
            'trade_name' => null,
            'document' => null,
            'notes' => null,
        ];
    }

    public function company(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CustomerType::Company,
            'name' => fake()->name(),
            'company_name' => fake()->company().' LTDA',
            'trade_name' => fake()->company(),
            'document' => '04252011000110',
        ]);
    }
}
