<?php

namespace Database\Factories;

use App\Enums\EmployeeToolListItemCondition;
use App\Models\EmployeeToolList;
use App\Models\ToolType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\EmployeeToolListItem>
 */
class EmployeeToolListItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_tool_list_id' => EmployeeToolList::factory(),
            'tool_type_id' => ToolType::factory(),
            'quantity' => fake()->numberBetween(1, 5),
            'condition' => EmployeeToolListItemCondition::Good->value,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
