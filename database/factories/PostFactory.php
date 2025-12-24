<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $thumbnails = ['1759568241_female.png', '1759571015_iPhone-17-Pro-Max.jpg', '1759592847_mis.jpg'];
        $categories = Category::pluck('id')->toArray();
        return [
            'user_id' => 1,
            'title' => fake()->sentence(),
            'content' => fake()->text(),
            'thumbnail' => 'uploads/' . fake()->randomElements($thumbnails),
            'category_id' => fake()->randomElements($categories),
        ];
    }

    public function configure(): static
    {
        $tags = Tag::pluck('id')->toArray();

        return $this->afterCreating(function (Post $post) use ($tags) {
            $post->tags()->sync(fake()->randomElements($tags, 2));
        });
    }
}
