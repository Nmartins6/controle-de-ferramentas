<?php

use App\Models\Position;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->withoutVite();
});

it('allows admins to create positions with active status by default', function () {
    $admin = User::factory()->admin()->create();

    $this
        ->actingAs($admin)
        ->post(route('positions.store'), [
            'name' => 'Mecânico',
            'description' => 'Manutenção mecânica industrial',
        ])
        ->assertRedirect(route('positions.index'));

    $this->assertDatabaseHas('positions', [
        'name' => 'Mecânico',
        'description' => 'Manutenção mecânica industrial',
        'active' => true,
        'deleted_at' => null,
    ]);
});

it('allows managers to create edit and deactivate positions', function () {
    $manager = User::factory()->manager()->create();
    $position = Position::factory()->create([
        'name' => 'Eletricista',
        'description' => null,
    ]);

    $this
        ->actingAs($manager)
        ->post(route('positions.store'), [
            'name' => 'Soldador',
            'description' => 'Solda e caldeiraria',
        ])
        ->assertRedirect(route('positions.index'));

    $this
        ->actingAs($manager)
        ->patch(route('positions.update', $position), [
            'name' => 'Eletricista Industrial',
            'description' => 'Manutenção elétrica',
            'active' => true,
        ])
        ->assertRedirect(route('positions.index'));

    $this
        ->actingAs($manager)
        ->patch(route('positions.deactivate', $position))
        ->assertRedirect(route('positions.index'));

    expect($position->refresh())
        ->name->toBe('Eletricista Industrial')
        ->description->toBe('Manutenção elétrica')
        ->active->toBeFalse()
        ->deleted_at->toBeNull();

    $this->assertDatabaseHas('positions', [
        'name' => 'Soldador',
        'active' => true,
    ]);
});

it('allows pcm users to view positions only', function () {
    $pcm = User::factory()->pcm()->create();
    Position::factory()->create(['name' => 'Eletromecânico']);

    $this
        ->actingAs($pcm)
        ->get(route('positions.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Positions/Index')
            ->where('can.manage', false)
            ->has('positions', 1));

    $this
        ->actingAs($pcm)
        ->get(route('positions.create'))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->post(route('positions.store'), ['name' => 'Técnico de Manutenção'])
        ->assertForbidden();

    $position = Position::query()->firstOrFail();

    $this
        ->actingAs($pcm)
        ->get(route('positions.edit', $position))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('positions.update', $position), ['name' => 'Outro Cargo'])
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('positions.deactivate', $position))
        ->assertForbidden();
});

it('prevents maintainers from accessing or managing positions', function () {
    $maintainer = User::factory()->maintainer()->create();
    $position = Position::factory()->create();

    $this
        ->actingAs($maintainer)
        ->get(route('positions.index'))
        ->assertForbidden();

    $this
        ->actingAs($maintainer)
        ->post(route('positions.store'), ['name' => 'Técnico de Manutenção'])
        ->assertForbidden();

    $this
        ->actingAs($maintainer)
        ->patch(route('positions.update', $position), ['name' => 'Cargo editado'])
        ->assertForbidden();

    $this
        ->actingAs($maintainer)
        ->patch(route('positions.deactivate', $position))
        ->assertForbidden();
});

it('requires a unique position name', function () {
    $manager = User::factory()->manager()->create();
    Position::factory()->create(['name' => 'Mecânico']);

    $this
        ->actingAs($manager)
        ->from(route('positions.create'))
        ->post(route('positions.store'), [
            'name' => 'Mecânico',
        ])
        ->assertRedirect(route('positions.create'))
        ->assertSessionHasErrors('name');

    expect(Position::query()->where('name', 'Mecânico')->count())->toBe(1);
});

it('requires a position name', function () {
    $manager = User::factory()->manager()->create();

    $this
        ->actingAs($manager)
        ->from(route('positions.create'))
        ->post(route('positions.store'), [
            'name' => '',
            'description' => 'Sem nome',
        ])
        ->assertRedirect(route('positions.create'))
        ->assertSessionHasErrors('name');
});

it('scopes active positions for future maintainer forms', function () {
    Position::factory()->create(['name' => 'Ativo']);
    Position::factory()->inactive()->create(['name' => 'Inativo']);

    expect(Position::query()->active()->pluck('name')->all())->toBe(['Ativo']);
});
