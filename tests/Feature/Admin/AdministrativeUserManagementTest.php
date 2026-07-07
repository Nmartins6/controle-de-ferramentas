<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

it('allows admins to create manager users', function (): void {
    $admin = User::factory()->admin()->create();

    $this
        ->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'Mariana Gestora',
            'email' => 'mariana.gestora@example.com',
            'role' => UserRole::Manager->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.users.index'));

    $user = User::query()->where('email', 'mariana.gestora@example.com')->firstOrFail();

    expect($user)
        ->name->toBe('Mariana Gestora')
        ->role->toBe(UserRole::Manager)
        ->active->toBeTrue()
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

it('allows admins to create pcm users', function (): void {
    $admin = User::factory()->admin()->create();

    $this
        ->actingAs($admin)
        ->post(route('admin.users.store'), [
            'name' => 'Paulo PCM',
            'email' => 'paulo.pcm@example.com',
            'role' => UserRole::Pcm->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.users.index'));

    $this->assertDatabaseHas('users', [
        'name' => 'Paulo PCM',
        'email' => 'paulo.pcm@example.com',
        'role' => UserRole::Pcm->value,
        'active' => true,
    ]);
});

it('allows admins to edit administrative users and reset passwords', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->manager()->create([
        'name' => 'Nome antigo',
        'email' => 'old.manager@example.com',
    ]);

    $this
        ->actingAs($admin)
        ->patch(route('admin.users.update', $user), [
            'name' => 'Nome atualizado',
            'email' => 'updated.manager@example.com',
            'role' => UserRole::Pcm->value,
            'active' => true,
        ])
        ->assertRedirect(route('admin.users.index'));

    $this
        ->actingAs($admin)
        ->patch(route('admin.users.reset-password', $user), [
            'password' => 'nova-senha-123',
            'password_confirmation' => 'nova-senha-123',
        ])
        ->assertRedirect(route('admin.users.edit', $user));

    expect($user->refresh())
        ->name->toBe('Nome atualizado')
        ->email->toBe('updated.manager@example.com')
        ->role->toBe(UserRole::Pcm)
        ->active->toBeTrue()
        ->and(Hash::check('nova-senha-123', $user->password))->toBeTrue();
});

it('prevents non admin users from managing administrative users', function (string $roleState): void {
    $user = User::factory()->{$roleState}()->create();
    $target = User::factory()->manager()->create();

    $this
        ->actingAs($user)
        ->get(route('admin.users.index'))
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->post(route('admin.users.store'), [
            'name' => 'Usuário bloqueado',
            'email' => 'blocked@example.com',
            'role' => UserRole::Manager->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->patch(route('admin.users.deactivate', $target))
        ->assertForbidden();
})->with([
    'manager',
    'pcm',
    'maintainer',
]);

it('does not allow duplicated user emails', function (): void {
    $admin = User::factory()->admin()->create();
    User::factory()->manager()->create(['email' => 'duplicated@example.com']);

    $this
        ->actingAs($admin)
        ->from(route('admin.users.create'))
        ->post(route('admin.users.store'), [
            'name' => 'E-mail repetido',
            'email' => 'duplicated@example.com',
            'role' => UserRole::Manager->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.users.create'))
        ->assertSessionHasErrors('email');

    expect(User::query()->where('email', 'duplicated@example.com')->count())->toBe(1);
});

it('does not allow creating maintainers through administrative user management', function (): void {
    $admin = User::factory()->admin()->create();

    $this
        ->actingAs($admin)
        ->from(route('admin.users.create'))
        ->post(route('admin.users.store'), [
            'name' => 'Manutentor fora do fluxo',
            'email' => 'maintainer.outside.flow@example.com',
            'role' => UserRole::Maintainer->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.users.create'))
        ->assertSessionHasErrors('role');

    expect(User::query()->where('email', 'maintainer.outside.flow@example.com')->exists())->toBeFalse();
});

it('does not allow admins to deactivate their own account', function (): void {
    $admin = User::factory()->admin()->create();

    $this
        ->actingAs($admin)
        ->patch(route('admin.users.deactivate', $admin))
        ->assertForbidden();

    expect($admin->refresh()->active)->toBeTrue();
});

it('prevents inactive users from logging in', function (): void {
    $user = User::factory()->manager()->create([
        'email' => 'inactive.manager@example.com',
        'password' => Hash::make('password123'),
        'active' => false,
    ]);

    $this
        ->post(route('login'), [
            'email' => 'inactive.manager@example.com',
            'password' => 'password123',
        ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
    expect($user->refresh()->active)->toBeFalse();
});

it('exposes only administrative users to the index page', function (): void {
    $admin = User::factory()->admin()->create();
    User::factory()->manager()->create(['name' => 'Gestor']);
    User::factory()->pcm()->create(['name' => 'PCM']);
    User::factory()->maintainer()->create(['name' => 'Manutentor']);

    $this
        ->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Users/Index')
            ->has('users', 3)
            ->where('users.0.role', UserRole::Admin->value)
            ->where('roles.0.value', UserRole::Admin->value));
});
