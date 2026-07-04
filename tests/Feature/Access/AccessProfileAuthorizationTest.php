<?php

use App\Enums\Permission;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Inertia\Testing\AssertableInertia as Assert;

it('seeds an initial admin user', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->first();

    expect($admin)
        ->not->toBeNull()
        ->and($admin->role)->toBe(UserRole::Admin)
        ->and($admin->hasPermission(Permission::ManageManagers))->toBeTrue();
});

it('exposes the authenticated user role to inertia pages', function () {
    $user = User::factory()->pcm()->create();

    $this
        ->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('auth.user.role', UserRole::Pcm->value));
});

it('allows admins to manage managers and access every base permission', function () {
    $admin = User::factory()->admin()->create();

    foreach (Permission::cases() as $permission) {
        expect(Gate::forUser($admin)->allows($permission->value))
            ->toBeTrue("Admin should be allowed to {$permission->value}");
    }
});

it('allows managers to manage operational records but not managers', function () {
    $manager = User::factory()->manager()->create();

    expect(Gate::forUser($manager)->allows(Permission::ManageMaintainers->value))->toBeTrue()
        ->and(Gate::forUser($manager)->allows(Permission::ManageToolLists->value))->toBeTrue()
        ->and(Gate::forUser($manager)->allows(Permission::ManageTools->value))->toBeTrue()
        ->and(Gate::forUser($manager)->allows(Permission::ManageRequests->value))->toBeTrue()
        ->and(Gate::forUser($manager)->allows(Permission::ManageDeliveries->value))->toBeTrue()
        ->and(Gate::forUser($manager)->allows(Permission::ManageIncidents->value))->toBeTrue()
        ->and(Gate::forUser($manager)->denies(Permission::ManageManagers->value))->toBeTrue()
        ->and(Gate::forUser($manager)->denies(Permission::ConfirmToolReceipt->value))->toBeTrue();
});

it('allows pcm users to view and generate pdfs but not manage operational records', function () {
    $pcm = User::factory()->pcm()->create();

    expect(Gate::forUser($pcm)->allows(Permission::ViewToolLists->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->allows(Permission::ViewTools->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->allows(Permission::ViewRequests->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->allows(Permission::ViewDeliveries->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->allows(Permission::ViewIncidents->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->allows(Permission::ViewReports->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->allows(Permission::GeneratePdf->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->denies(Permission::ManageManagers->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->denies(Permission::ManageDeliveries->value))->toBeTrue()
        ->and(Gate::forUser($pcm)->denies(Permission::ConfirmToolReceipt->value))->toBeTrue();
});

it('allows maintainers to perform only their own operational actions', function () {
    $maintainer = User::factory()->maintainer()->create();

    expect(Gate::forUser($maintainer)->allows(Permission::ViewOwnToolList->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->allows(Permission::RequestTools->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->allows(Permission::ReportToolIncident->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->allows(Permission::RequestToolListUpdate->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->allows(Permission::ConfirmToolReceipt->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->denies(Permission::ManageManagers->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->denies(Permission::ManageTools->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->denies(Permission::ViewToolLists->value))->toBeTrue()
        ->and(Gate::forUser($maintainer)->denies(Permission::GeneratePdf->value))->toBeTrue();
});

it('denies restricted gates through backend authorization', function () {
    $user = User::factory()->maintainer()->create();

    Gate::forUser($user)->authorize(Permission::ManageManagers->value);
})->throws(AuthorizationException::class);

