<?php

namespace Database\Factories;

use App\Models\StandardToolKit;
use App\Models\ToolType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\StandardToolKitItem>
 */
class StandardToolKitItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'standard_tool_kit_id' => StandardToolKit::factory(),
            'tool_type_id' => ToolType::factory(),
            'quantity' => fake()->numberBetween(1, 5),
            'required' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function optional(): static
    {
        return $this->state(fn (array $attributes): array => [
            'required' => false,
        ]);
    }
}
