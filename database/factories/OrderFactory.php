<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(100, 500) * 1000;
        $shipping = 15000;
        return [
            'code' => 'FK-' . now()->format('ymd') . '-' . strtoupper(fake()->bothify('??###')),
            'user_id' => User::factory()->state(['role' => 'pelanggan']),
            'store_id' => Store::factory(),
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'shipping_method' => 'reguler',
            'total' => $subtotal + $shipping,
            'shipping_name' => fake()->name(),
            'shipping_phone' => '0813' . fake()->numerify('########'),
            'shipping_address' => fake()->streetAddress(),
            'payment_method' => fake()->randomElement(['transfer', 'cod']),
            'status' => 'menunggu_konfirmasi',
        ];
    }
}
