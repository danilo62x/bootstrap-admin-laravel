<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'number'      => 'ORD-' . strtoupper(Str::random(8)),
            'customer_id' => Customer::factory(),
            'total'       => $this->faker->randomFloat(2, 50, 5000),
            'status'      => $this->faker->randomElement(['pending', 'paid', 'shipped', 'cancelled']),
            'placed_at'   => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
