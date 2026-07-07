<?php

use App\Enums\UserRole;
use App\Models\EmployeeProfile;
use App\Models\Position;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

it('allows admins to create maintainers with a new user and normalized tool code', function () {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $team = maintenanceTeamForManager($manager);
    $position = Position::factory()->create(['name' => 'Mecânico']);

    $this
        ->actingAs($admin)
        ->post(route('employees.store'), [
            'name' => 'Nicolas Manutentor',
            'email' => 'nicolas@example.com',
            'password' => 'initial-password',
            'password_confirmation' => 'initial-password',
            'position_id' => $position->id,
            'maintenance_team_id' => $team->id,
            'tool_code' => '18d',
            'notes' => 'Turno A',
        ])
        ->assertRedirect(route('employees.index'));

    $user = User::query()->where('email', 'nicolas@example.com')->firstOrFail();
    $profile = EmployeeProfile::query()->where('user_id', $user->id)->firstOrFail();

    expect($user->role)->toBe(UserRole::Maintainer)
        ->and($profile->position_id)->toBe($position->id)
        ->and($profile->maintenance_team_id)->toBe($team->id)
        ->and($profile->tool_code)->toBe('18D')
        ->and($profile->active)->toBeTrue()
        ->and($profile->notes)->toBe('Turno A');
});

it('allows managers to link edit and deactivate maintainer profiles', function () {
    $manager = User::factory()->manager()->create();
    $team = maintenanceTeamForManager($manager);
    $user = User::factory()->maintainer()->create();
    $position = Position::factory()->create(['name' => 'Eletricista']);
    $newPosition = Position::factory()->create(['name' => 'Eletromecânico']);

    $this
        ->actingAs($manager)
        ->post(route('employees.store'), [
            'user_id' => $user->id,
            'position_id' => $position->id,
            'maintenance_team_id' => $team->id,
            'tool_code' => '22a',
            'notes' => null,
        ])
        ->assertRedirect(route('employees.index'));

    $profile = EmployeeProfile::query()->where('user_id', $user->id)->firstOrFail();

    $this
        ->actingAs($manager)
        ->patch(route('employees.update', $profile), [
            'position_id' => $newPosition->id,
            'maintenance_team_id' => $team->id,
            'active' => true,
            'notes' => 'Apto para elétrica e mecânica',
        ])
        ->assertRedirect(route('employees.show', $profile));

    $this
        ->actingAs($manager)
        ->patch(route('employees.deactivate', $profile))
        ->assertRedirect(route('employees.show', $profile));

    expect($profile->refresh())
        ->position_id->toBe($newPosition->id)
        ->maintenance_team_id->toBe($team->id)
        ->tool_code->toBe('22A')
        ->notes->toBe('Apto para elétrica e mecânica')
        ->active->toBeFalse()
        ->deleted_at->toBeNull();
});

it('allows pcm users to view maintainer profiles only', function () {
    $pcm = User::factory()->pcm()->create();
    $profile = EmployeeProfile::factory()->create();

    $this
        ->actingAs($pcm)
        ->get(route('employees.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Employees/Index')
            ->where('can.manage', false)
            ->has('employees', 1));

    $this
        ->actingAs($pcm)
        ->get(route('employees.show', $profile))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Employees/Show')
            ->where('employee.id', $profile->id));

    $this
        ->actingAs($pcm)
        ->get(route('employees.create'))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->post(route('employees.store'), [])
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->get(route('employees.edit', $profile))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('employees.update', $profile), [])
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('employees.deactivate', $profile))
        ->assertForbidden();
});

it('allows maintainers to view only their own profile', function () {
    $ownUser = User::factory()->maintainer()->create();
    $ownProfile = EmployeeProfile::factory()->for($ownUser, 'user')->create();
    $otherProfile = EmployeeProfile::factory()->create();

    $this
        ->actingAs($ownUser)
        ->get(route('employees.show', $ownProfile))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Employees/Show')
            ->where('employee.id', $ownProfile->id));

    $this
        ->actingAs($ownUser)
        ->get(route('employees.show', $otherProfile))
        ->assertForbidden();

    $this
        ->actingAs($ownUser)
        ->get(route('employees.index'))
        ->assertForbidden();

    $this
        ->actingAs($ownUser)
        ->post(route('employees.store'), [])
        ->assertForbidden();

    $this
        ->actingAs($ownUser)
        ->patch(route('employees.update', $ownProfile), [
            'position_id' => $ownProfile->position_id,
            'active' => true,
            'notes' => 'Tentativa indevida',
            'tool_code' => '999',
        ])
        ->assertForbidden();

    $this
        ->actingAs($ownUser)
        ->patch(route('employees.deactivate', $ownProfile))
        ->assertForbidden();
});

it('requires a tool code', function () {
    $manager = User::factory()->manager()->create();
    $position = Position::factory()->create();

    $this
        ->actingAs($manager)
        ->from(route('employees.create'))
        ->post(route('employees.store'), [
            'name' => 'Sem Código',
            'email' => 'sem.codigo@example.com',
            'password' => 'initial-password',
            'password_confirmation' => 'initial-password',
            'position_id' => $position->id,
            'tool_code' => '',
        ])
        ->assertRedirect(route('employees.create'))
        ->assertSessionHasErrors('tool_code');
});

it('requires a globally unique tool code even when the existing profile is inactive', function () {
    $manager = User::factory()->manager()->create();
    $position = Position::factory()->create();
    EmployeeProfile::factory()->inactive()->create(['tool_code' => '18D']);

    $this
        ->actingAs($manager)
        ->from(route('employees.create'))
        ->post(route('employees.store'), [
            'name' => 'Código Duplicado',
            'email' => 'duplicado@example.com',
            'password' => 'initial-password',
            'password_confirmation' => 'initial-password',
            'position_id' => $position->id,
            'tool_code' => '18d',
        ])
        ->assertRedirect(route('employees.create'))
        ->assertSessionHasErrors('tool_code');

    expect(EmployeeProfile::query()->where('tool_code', '18D')->count())->toBe(1);
});

it('does not allow linking a profile to a non-maintainer user', function () {
    $manager = User::factory()->manager()->create();
    $user = User::factory()->manager()->create();
    $position = Position::factory()->create();

    $this
        ->actingAs($manager)
        ->from(route('employees.create'))
        ->post(route('employees.store'), [
            'user_id' => $user->id,
            'position_id' => $position->id,
            'tool_code' => '45B',
        ])
        ->assertRedirect(route('employees.create'))
        ->assertSessionHasErrors('user_id');
});

it('does not allow linking a profile to an inactive position', function () {
    $manager = User::factory()->manager()->create();
    $position = Position::factory()->inactive()->create();

    $this
        ->actingAs($manager)
        ->from(route('employees.create'))
        ->post(route('employees.store'), [
            'name' => 'Cargo Inativo',
            'email' => 'cargo.inativo@example.com',
            'password' => 'initial-password',
            'password_confirmation' => 'initial-password',
            'position_id' => $position->id,
            'tool_code' => '90C',
        ])
        ->assertRedirect(route('employees.create'))
        ->assertSessionHasErrors('position_id');
});
