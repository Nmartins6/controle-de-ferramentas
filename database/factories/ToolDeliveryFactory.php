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
            'confirmed_by_user_id' => null,
            'confirmed_at' => null,
            'refused_by_user_id' => null,
            'refused_at' => null,
            'refusal_reason' => null,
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

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolDeliveryStatus::Confirmed->value,
            'confirmed_by_user_id' => User::factory()->maintainer(),
            'confirmed_at' => now(),
        ]);
    }

    public function refused(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ToolDeliveryStatus::Refused->value,
            'refused_by_user_id' => User::factory()->maintainer(),
            'refused_at' => now(),
            'refusal_reason' => fake()->sentence(),
        ]);
    }
}
