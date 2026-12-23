<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Store> */
class StoreFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company() . ' Florist';
        return [
            'user_id' => User::factory()->state(['role' => 'pemilik']),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 9999),
            'description' => fake()->sentence(12),
            'address' => fake()->streetAddress(),
            'city' => fake()->randomElement(['Jakarta Selatan', 'Bandung', 'Yogyakarta', 'Surabaya']),
            'phone' => '0812' . fake()->numerify('########'),
            'is_active' => true,
        ];
    }
}
