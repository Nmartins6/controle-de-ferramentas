<?php

namespace Database\Factories;

use App\Enums\ToolIncidentStatus;
use App\Enums\ToolIncidentType;
use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolIncident>
 */
class ToolIncidentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_profile_id' => EmployeeProfile::factory(),
            'reported_by_user_id' => User::factory()->maintainer(),
            'tool_type_id' => null,
            'employee_tool_list_item_id' => null,
            'type' => fake()->randomElement(ToolIncidentType::values()),
            'status' => ToolIncidentStatus::Open->value,
            'description' => fake()->sentence(),
            'resolution_notes' => null,
            'resolved_by_user_id' => null,
            'resolved_at' => null,
            'cancelled_at' => null,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolIncidentStatus::Open->value,
            'resolution_notes' => null,
            'resolved_by_user_id' => null,
            'resolved_at' => null,
            'cancelled_at' => null,
        ]);
    }

    public function inReview(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolIncidentStatus::InReview->value,
        ]);
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolIncidentStatus::Resolved->value,
            'resolution_notes' => fake()->sentence(),
            'resolved_by_user_id' => User::factory()->manager(),
            'resolved_at' => now(),
            'cancelled_at' => null,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolIncidentStatus::Cancelled->value,
            'cancelled_at' => now(),
        ]);
    }
}
