<?php

use App\Models\EmployeeProfile;
use App\Models\MaintenanceTeam;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->withoutVite();
});

function validMaintenanceTeamPayload(User $manager, array $overrides = []): array
{
    return array_replace([
        'name' => 'Equipe Manutenção Geral',
        'manager_user_id' => $manager->id,
        'notes' => 'Responsável pelo atendimento das linhas principais.',
    ], $overrides);
}

it('allows admins to manage maintenance teams', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $newManager = User::factory()->manager()->create();

    $this
        ->actingAs($admin)
        ->post(route('maintenance-teams.store'), validMaintenanceTeamPayload($manager))
        ->assertRedirect(route('maintenance-teams.index'));

    $team = MaintenanceTeam::query()->where('name', 'Equipe Manutenção Geral')->firstOrFail();

    expect($team)
        ->manager_user_id->toBe($manager->id)
        ->active->toBeTrue()
        ->notes->toBe('Responsável pelo atendimento das linhas principais.');

    $this
        ->actingAs($admin)
        ->patch(route('maintenance-teams.update', $team), [
            'name' => 'Equipe Manutenção Turno A',
            'manager_user_id' => $newManager->id,
            'active' => true,
            'notes' => 'Equipe atualizada.',
        ])
        ->assertRedirect(route('maintenance-teams.show', $team));

    $this
        ->actingAs($admin)
        ->patch(route('maintenance-teams.deactivate', $team))
        ->assertRedirect(route('maintenance-teams.show', $team));

    expect($team->refresh())
        ->name->toBe('Equipe Manutenção Turno A')
        ->manager_user_id->toBe($newManager->id)
        ->active->toBeFalse()
        ->deleted_at->toBeNull();
});

it('requires the team responsible user to be a manager', function (): void {
    $admin = User::factory()->admin()->create();
    $pcm = User::factory()->pcm()->create();

    $this
        ->actingAs($admin)
        ->from(route('maintenance-teams.create'))
        ->post(route('maintenance-teams.store'), validMaintenanceTeamPayload($pcm))
        ->assertRedirect(route('maintenance-teams.create'))
        ->assertSessionHasErrors('manager_user_id');

    expect(MaintenanceTeam::query()->count())->toBe(0);
});

it('scopes maintenance team visibility by role', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $pcm = User::factory()->pcm()->create();
    $maintainer = User::factory()->maintainer()->create();

    $ownTeam = MaintenanceTeam::factory()->create([
        'name' => 'Equipe Própria',
        'manager_user_id' => $manager->id,
    ]);
    $otherTeam = MaintenanceTeam::factory()->create([
        'name' => 'Equipe Outra',
        'manager_user_id' => $otherManager->id,
    ]);

    $this
        ->actingAs($admin)
        ->get(route('maintenance-teams.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('MaintenanceTeams/Index')
            ->has('teams', 2));

    $this
        ->actingAs($pcm)
        ->get(route('maintenance-teams.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('MaintenanceTeams/Index')
            ->where('can.manage', false)
            ->has('teams', 2));

    $this
        ->actingAs($manager)
        ->get(route('maintenance-teams.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('MaintenanceTeams/Index')
            ->where('can.manage', false)
            ->has('teams', 1)
            ->where('teams.0.name', 'Equipe Própria'));

    $this
        ->actingAs($manager)
        ->get(route('maintenance-teams.show', $ownTeam))
        ->assertOk();

    $this
        ->actingAs($manager)
        ->get(route('maintenance-teams.show', $otherTeam))
        ->assertForbidden();

    $this
        ->actingAs($manager)
        ->get(route('maintenance-teams.create'))
        ->assertForbidden();

    $this
        ->actingAs($maintainer)
        ->get(route('maintenance-teams.index'))
        ->assertForbidden();
});

it('requires employee profiles to use active teams', function (): void {
    $admin = User::factory()->admin()->create();
    $inactiveTeam = MaintenanceTeam::factory()->inactive()->create();
    $position = \App\Models\Position::factory()->create();

    $this
        ->actingAs($admin)
        ->from(route('employees.create'))
        ->post(route('employees.store'), [
            'name' => 'Equipe Inativa',
            'email' => 'equipe.inativa@example.com',
            'password' => 'initial-password',
            'password_confirmation' => 'initial-password',
            'position_id' => $position->id,
            'maintenance_team_id' => $inactiveTeam->id,
            'tool_code' => '77Z',
        ])
        ->assertRedirect(route('employees.create'))
        ->assertSessionHasErrors('maintenance_team_id');

    expect(EmployeeProfile::query()->where('tool_code', '77Z')->exists())->toBeFalse();
});
