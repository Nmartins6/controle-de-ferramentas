<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolCategory>
 */
class ToolCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Alicates',
                'Chaves',
                'Medicao',
                'Solda',
                'EPI',
                'Organizacao',
                'Eletrica',
            ]).fake()->unique()->numberBetween(1, 999),
            'description' => fake()->optional()->sentence(),
            'active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => false,
        ]);
    }
}
