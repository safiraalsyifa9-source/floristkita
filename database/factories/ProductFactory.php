<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Buket ' . fake()->words(2, true);
        return [
            'store_id' => Store::factory(),
            'category_id' => Category::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(100, 99999),
            'description' => fake()->paragraph(2),
            'price' => fake()->numberBetween(75, 500) * 1000,
            'stock' => fake()->numberBetween(5, 40),
            'image' => 'images/products/mawar-merah.svg',
            'is_active' => true,
            'is_featured' => false,
        ];
    }
}
