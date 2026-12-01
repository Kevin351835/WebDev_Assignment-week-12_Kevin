<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'urutan' => fake()->numberBetween(1, 100),
            'judul' => fake()->sentence(),
            'isi' => fake()->paragraphs(3, true),
        ];
    }
}