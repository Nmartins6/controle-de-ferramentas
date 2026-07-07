<?php

namespace Database\Factories;

use App\Models\EmployeeProfile;
use App\Models\MaintenanceTeam;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeProfile>
 */
class EmployeeProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->maintainer(),
            'position_id' => Position::factory(),
            'maintenance_team_id' => MaintenanceTeam::factory(),
            'tool_code' => mb_strtoupper(fake()->unique()->bothify('##?')),
            'active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }

    public function forMaintenanceTeam(MaintenanceTeam $team): static
    {
        return $this->state(fn (array $attributes): array => [
            'maintenance_team_id' => $team->id,
        ]);
    }
}
