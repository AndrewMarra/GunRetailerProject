<?php

namespace App\Modules\Orders\Database\Factories;

use App\Models\User;
use App\Modules\Orders\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 50, 2500);
        $tax = round($subtotal * 0.0825, 2);

        return [
            'user_id' => User::factory(),
            'order_number' => 'ARM-'.fake()->unique()->numerify('######'),
            'status' => fake()->randomElement(Order::STATUSES),
            'shipping_method' => fake()->randomElement(Order::SHIPPING_METHODS),
            'ffl_dealer_id' => null,
            'pickup_date' => null,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => 0,
            'total' => round($subtotal + $tax, 2),
            'placed_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
