<?php

namespace Database\Factories;

use App\Models\MaintenanceTeam;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceTeam>
 */
class MaintenanceTeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Equipe '.fake()->unique()->words(2, true),
            'manager_user_id' => User::query()
                ->where('role', UserRole::Manager->value)
                ->value('id') ?? User::factory()->manager(),
            'active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'active' => false,
        ]);
    }
}
