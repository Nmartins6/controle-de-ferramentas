<?php

namespace Database\Factories;

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\EmployeeToolList>
 */
class EmployeeToolListFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_profile_id' => EmployeeProfile::factory(),
            'status' => EmployeeToolListStatus::PendingInitialSetup->value,
            'active' => true,
            'last_reviewed_at' => null,
            'review_due_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function updated(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => EmployeeToolListStatus::Updated->value,
            'last_reviewed_at' => now(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => false,
        ]);
    }
}
