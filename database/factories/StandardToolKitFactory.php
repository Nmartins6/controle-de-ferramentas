<?php

namespace Database\Factories;

use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\StandardToolKit>
 */
class StandardToolKitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'position_id' => Position::factory(),
            'name' => fake()->unique()->bothify('Lista padrao ###'),
            'description' => fake()->optional()->sentence(),
            'active' => true,
            'is_primary' => false,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => false,
            'is_primary' => false,
        ]);
    }

    public function primary(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => true,
            'is_primary' => true,
        ]);
    }
}
