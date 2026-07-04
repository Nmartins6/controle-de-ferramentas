<?php

use App\Models\ToolCategory;
use App\Models\ToolType;
use App\Models\User;

beforeEach(function (): void {
    $this->withoutVite();
});

it('allows admins and managers to manage tool types', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $category = ToolCategory::factory()->create(['name' => 'Alicates']);
    $newCategory = ToolCategory::factory()->create(['name' => 'Chaves']);

    $this
        ->actingAs($admin)
        ->post(route('tool-types.store'), [
            'tool_category_id' => $category->id,
            'name' => 'Alicate Universal 8"',
            'description' => 'Modelo base para lista.',
            'purchase_url' => 'https://example.com/alicate',
            'notes' => 'Preferir cabo isolado.',
        ])
        ->assertRedirect(route('tool-types.index'));

    $toolType = ToolType::query()->where('name', 'Alicate Universal 8"')->first();

    expect($toolType)->not->toBeNull()
        ->and($toolType->tool_category_id)->toBe($category->id)
        ->and($toolType->unit)->toBe('un')
        ->and($toolType->active)->toBeTrue();

    $this
        ->actingAs($manager)
        ->patch(route('tool-types.update', $toolType), [
            'tool_category_id' => $newCategory->id,
            'name' => 'Chave Combinada 10mm',
            'description' => 'Atualizado pelo gestor.',
            'unit' => 'un',
            'purchase_url' => 'https://example.com/chave',
            'notes' => 'Comprar em aco inox quando possivel.',
            'active' => true,
        ])
        ->assertRedirect(route('tool-types.show', $toolType));

    expect($toolType->refresh())
        ->tool_category_id->toBe($newCategory->id)
        ->name->toBe('Chave Combinada 10mm')
        ->description->toBe('Atualizado pelo gestor.')
        ->unit->toBe('un')
        ->purchase_url->toBe('https://example.com/chave')
        ->notes->toBe('Comprar em aco inox quando possivel.')
        ->active->toBeTrue();

    $this
        ->actingAs($manager)
        ->patch(route('tool-types.deactivate', $toolType))
        ->assertRedirect(route('tool-types.show', $toolType));

    expect($toolType->refresh()->active)->toBeFalse();
});

it('allows pcm and maintainers to view tool types only', function (): void {
    $toolType = ToolType::factory()->create();
    $category = ToolCategory::factory()->create();
    $pcm = User::factory()->pcm()->create();
    $maintainer = User::factory()->maintainer()->create();

    foreach ([$pcm, $maintainer] as $user) {
        $this
            ->actingAs($user)
            ->get(route('tool-types.index'))
            ->assertOk();

        $this
            ->actingAs($user)
            ->get(route('tool-types.show', $toolType))
            ->assertOk();

        $this
            ->actingAs($user)
            ->get(route('tool-types.create'))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->post(route('tool-types.store'), [
                'tool_category_id' => $category->id,
                'name' => 'Multimetro Digital',
            ])
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->get(route('tool-types.edit', $toolType))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->patch(route('tool-types.update', $toolType), [
                'tool_category_id' => $category->id,
                'name' => 'Multimetro Digital',
                'unit' => 'un',
            ])
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->patch(route('tool-types.deactivate', $toolType))
            ->assertForbidden();
    }
});

it('requires a category for tool types', function (): void {
    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('tool-types.store'), [
            'name' => 'Lanterna Recarregavel',
        ])
        ->assertInvalid(['tool_category_id']);
});

it('does not allow a tool type to use an inactive category', function (): void {
    $category = ToolCategory::factory()->inactive()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('tool-types.store'), [
            'tool_category_id' => $category->id,
            'name' => 'Multimetro Digital',
        ])
        ->assertInvalid(['tool_category_id']);
});

it('does not allow duplicate tool type names inside the same category', function (): void {
    $category = ToolCategory::factory()->create();
    $otherCategory = ToolCategory::factory()->create();

    ToolType::factory()->create([
        'tool_category_id' => $category->id,
        'name' => 'Alicate Universal 8"',
    ]);

    $admin = User::factory()->admin()->create();

    $this
        ->actingAs($admin)
        ->post(route('tool-types.store'), [
            'tool_category_id' => $category->id,
            'name' => 'Alicate Universal 8"',
        ])
        ->assertInvalid(['name']);

    $this
        ->actingAs($admin)
        ->post(route('tool-types.store'), [
            'tool_category_id' => $otherCategory->id,
            'name' => 'Alicate Universal 8"',
        ])
        ->assertRedirect(route('tool-types.index'));
});

it('requires a tool type name', function (): void {
    $category = ToolCategory::factory()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('tool-types.store'), [
            'tool_category_id' => $category->id,
            'name' => '',
        ])
        ->assertInvalid(['name']);
});
