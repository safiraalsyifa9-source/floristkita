<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Address> */
class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'label' => fake()->randomElement(['Rumah', 'Kantor', 'Hadiah']),
            'recipient_name' => fake()->name(),
            'phone' => '0813' . fake()->numerify('########'),
            'city' => fake()->randomElement(['Jakarta Selatan', 'Bandung', 'Yogyakarta', 'Surabaya']),
            'postal_code' => fake()->postcode(),
            'full_address' => fake()->streetAddress(),
            'is_default' => false,
        ];
    }
}
