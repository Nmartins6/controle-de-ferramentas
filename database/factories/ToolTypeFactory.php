<?php

namespace Database\Factories;

use App\Models\ToolCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolType>
 */
class ToolTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tool_category_id' => ToolCategory::factory(),
            'name' => fake()->unique()->randomElement([
                'Alicate Universal 8"',
                'Chave Combinada 10mm',
                'Multimetro Digital',
                'Lanterna Recarregavel',
                'Marreta 1kg',
            ]).fake()->unique()->numberBetween(1, 999),
            'description' => fake()->optional()->sentence(),
            'unit' => 'un',
            'active' => true,
            'purchase_url' => fake()->optional()->url(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => false,
        ]);
    }
}
