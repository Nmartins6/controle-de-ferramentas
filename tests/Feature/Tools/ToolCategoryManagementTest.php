<?php

use App\Models\ToolCategory;
use App\Models\User;

beforeEach(function (): void {
    $this->withoutVite();
});

it('allows admins and managers to manage tool categories', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();

    $this
        ->actingAs($admin)
        ->post(route('tool-categories.store'), [
            'name' => 'Alicates',
            'description' => 'Ferramentas de aperto e corte.',
        ])
        ->assertRedirect(route('tool-categories.index'));

    $category = ToolCategory::query()->where('name', 'Alicates')->first();

    expect($category)->not->toBeNull()
        ->and($category->active)->toBeTrue();

    $this
        ->actingAs($manager)
        ->patch(route('tool-categories.update', $category), [
            'name' => 'Alicates manuais',
            'description' => 'Categoria revisada.',
            'active' => true,
        ])
        ->assertRedirect(route('tool-categories.show', $category));

    expect($category->refresh())
        ->name->toBe('Alicates manuais')
        ->description->toBe('Categoria revisada.')
        ->active->toBeTrue();

    $this
        ->actingAs($manager)
        ->patch(route('tool-categories.deactivate', $category))
        ->assertRedirect(route('tool-categories.show', $category));

    expect($category->refresh()->active)->toBeFalse();
});

it('allows pcm and maintainers to view tool categories only', function (): void {
    $category = ToolCategory::factory()->create();
    $pcm = User::factory()->pcm()->create();
    $maintainer = User::factory()->maintainer()->create();

    foreach ([$pcm, $maintainer] as $user) {
        $this
            ->actingAs($user)
            ->get(route('tool-categories.index'))
            ->assertOk();

        $this
            ->actingAs($user)
            ->get(route('tool-categories.show', $category))
            ->assertOk();

        $this
            ->actingAs($user)
            ->get(route('tool-categories.create'))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->post(route('tool-categories.store'), [
                'name' => 'Chaves',
            ])
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->get(route('tool-categories.edit', $category))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->patch(route('tool-categories.update', $category), [
                'name' => 'Chaves',
            ])
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->patch(route('tool-categories.deactivate', $category))
            ->assertForbidden();
    }
});

it('requires a unique tool category name', function (): void {
    ToolCategory::factory()->create(['name' => 'Medicao']);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('tool-categories.store'), [
            'name' => 'Medicao',
        ])
        ->assertInvalid(['name']);
});

it('requires a tool category name', function (): void {
    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('tool-categories.store'), [
            'name' => '',
        ])
        ->assertInvalid(['name']);
});
