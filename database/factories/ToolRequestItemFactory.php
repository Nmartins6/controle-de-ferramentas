<?php

namespace Database\Factories;

use App\Models\ToolRequest;
use App\Models\ToolType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolRequestItem>
 */
class ToolRequestItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tool_request_id' => ToolRequest::factory(),
            'tool_type_id' => ToolType::factory(),
            'quantity' => fake()->numberBetween(1, 4),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
