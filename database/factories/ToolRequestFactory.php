<?php

namespace Database\Factories;

use App\Enums\ToolRequestReason;
use App\Enums\ToolRequestStatus;
use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolRequest>
 */
class ToolRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_profile_id' => EmployeeProfile::factory(),
            'requested_by_user_id' => User::factory()->manager(),
            'status' => ToolRequestStatus::Pending->value,
            'reason' => fake()->randomElement(ToolRequestReason::values()),
            'notes' => fake()->optional()->sentence(),
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolRequestStatus::Pending->value,
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolRequestStatus::Approved->value,
            'reviewed_by_user_id' => User::factory()->manager(),
            'reviewed_at' => now(),
            'review_notes' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolRequestStatus::Rejected->value,
            'reviewed_by_user_id' => User::factory()->manager(),
            'reviewed_at' => now(),
            'review_notes' => fake()->sentence(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolRequestStatus::Cancelled->value,
        ]);
    }
}
