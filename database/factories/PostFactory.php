<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(5);
        return [
            'user_id' => User::factory(),
            'post_category_id' => PostCategory::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 99999),
            'type' => 'inspirasi',
            'body' => fake()->paragraph(3),
            'image' => 'images/products/peony-meja.svg',
            'status' => 'published',
            'views_count' => fake()->numberBetween(5, 250),
        ];
    }
}
