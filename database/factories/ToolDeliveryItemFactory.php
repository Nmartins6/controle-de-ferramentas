<?php

namespace Database\Factories;

use App\Models\ToolDelivery;
use App\Models\ToolType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolDeliveryItem>
 */
class ToolDeliveryItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tool_delivery_id' => ToolDelivery::factory(),
            'tool_type_id' => ToolType::factory(),
            'quantity' => fake()->numberBetween(1, 4),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
