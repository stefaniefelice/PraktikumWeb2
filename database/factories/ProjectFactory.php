<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'title'       => $title,
            'slug'        => Str::slug($title),
            'description' => fake()->paragraphs(3, true),
            'tech_stack'  => 'Laravel, MySQL',
            'status'      => 'published',
            'is_featured' => false,
        ];
    }
}