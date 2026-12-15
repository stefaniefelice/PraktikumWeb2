<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'  => fake()->unique()->word(),
            'level' => fake()->numberBetween(10, 100),
        ];
    }
}