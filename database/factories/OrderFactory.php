<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
      return [
    'external_order_id' => fake()->uuid(),
    'sales_channel' => fake()->randomElement([
        'amazon',
        'shopify',
        'website'
    ]),
    'total_amount' => fake()->numberBetween(100,5000),
    'ordered_at' => fake()->dateTimeThisYear()
];
    }
}
