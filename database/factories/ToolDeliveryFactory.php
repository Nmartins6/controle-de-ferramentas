<?php

namespace Database\Factories;

use App\Enums\ToolDeliveryStatus;
use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ToolDelivery>
 */
class ToolDeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_profile_id' => EmployeeProfile::factory(),
            'tool_request_id' => null,
            'delivered_by_user_id' => User::factory()->manager(),
            'status' => ToolDeliveryStatus::PendingConfirmation->value,
            'delivered_at' => now(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function pendingConfirmation(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolDeliveryStatus::PendingConfirmation->value,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolDeliveryStatus::Cancelled->value,
        ]);
    }
}
