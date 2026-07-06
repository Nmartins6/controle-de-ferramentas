<?php

use App\Models\Position;
use App\Models\StandardToolKit;
use App\Models\StandardToolKitItem;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Database\QueryException;

beforeEach(function (): void {
    $this->withoutVite();
});

it('allows admins and managers to manage standard tool kits', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $position = Position::factory()->create(['name' => 'Eletricista']);
    $otherPosition = Position::factory()->create(['name' => 'Mecanico']);
    $toolType = ToolType::factory()->create(['name' => 'Multimetro Digital']);

    $this
        ->actingAs($admin)
        ->post(route('standard-tool-kits.store'), [
            'position_id' => $position->id,
            'name' => 'Lista padrao eletricista',
            'description' => 'Ferramentas iniciais.',
            'is_primary' => true,
        ])
        ->assertRedirect(route('standard-tool-kits.index'));

    $kit = StandardToolKit::query()->where('name', 'Lista padrao eletricista')->first();

    expect($kit)->not->toBeNull()
        ->and($kit->position_id)->toBe($position->id)
        ->and($kit->active)->toBeTrue()
        ->and($kit->is_primary)->toBeTrue();

    $this
        ->actingAs($manager)
        ->patch(route('standard-tool-kits.update', $kit), [
            'position_id' => $otherPosition->id,
            'name' => 'Lista padrao revisada',
            'description' => 'Ferramentas revisadas.',
            'active' => true,
            'is_primary' => true,
        ])
        ->assertRedirect(route('standard-tool-kits.show', $kit));

    expect($kit->refresh())
        ->position_id->toBe($otherPosition->id)
        ->name->toBe('Lista padrao revisada')
        ->description->toBe('Ferramentas revisadas.')
        ->active->toBeTrue()
        ->is_primary->toBeTrue();

    $this
        ->actingAs($manager)
        ->post(route('standard-tool-kits.items.store', $kit), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
            'required' => true,
            'notes' => 'Obrigatorio para eletrica.',
        ])
        ->assertRedirect(route('standard-tool-kits.show', $kit));

    $item = $kit->items()->where('tool_type_id', $toolType->id)->first();

    expect($item)->not->toBeNull()
        ->and($item->quantity)->toBe('1.00')
        ->and($item->required)->toBeTrue()
        ->and($item->notes)->toBe('Obrigatorio para eletrica.');

    $this
        ->actingAs($manager)
        ->patch(route('standard-tool-kits.items.update', [$kit, $item]), [
            'tool_type_id' => $toolType->id,
            'quantity' => 2,
            'required' => false,
            'notes' => 'Atualizado.',
        ])
        ->assertRedirect(route('standard-tool-kits.show', $kit));

    expect($item->refresh())
        ->quantity->toBe('2.00')
        ->required->toBeFalse()
        ->notes->toBe('Atualizado.');

    $this
        ->actingAs($manager)
        ->delete(route('standard-tool-kits.items.destroy', [$kit, $item]))
        ->assertRedirect(route('standard-tool-kits.show', $kit));

    expect(StandardToolKitItem::query()->whereKey($item->id)->exists())->toBeFalse();
});

it('allows pcm and maintainers to view standard tool kits only', function (): void {
    $kit = StandardToolKit::factory()->create();
    $toolType = ToolType::factory()->create();
    $pcm = User::factory()->pcm()->create();
    $maintainer = User::factory()->maintainer()->create();

    foreach ([$pcm, $maintainer] as $user) {
        $this
            ->actingAs($user)
            ->get(route('standard-tool-kits.index'))
            ->assertOk();

        $this
            ->actingAs($user)
            ->get(route('standard-tool-kits.show', $kit))
            ->assertOk();

        $this
            ->actingAs($user)
            ->get(route('standard-tool-kits.create'))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->post(route('standard-tool-kits.store'), [
                'position_id' => $kit->position_id,
                'name' => 'Nao permitido',
            ])
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->get(route('standard-tool-kits.edit', $kit))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->patch(route('standard-tool-kits.update', $kit), [
                'position_id' => $kit->position_id,
                'name' => 'Nao permitido',
            ])
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->patch(route('standard-tool-kits.deactivate', $kit))
            ->assertForbidden();

        $this
            ->actingAs($user)
            ->post(route('standard-tool-kits.items.store', $kit), [
                'tool_type_id' => $toolType->id,
                'quantity' => 1,
            ])
            ->assertForbidden();
    }
});

it('requires an active position for standard tool kits', function (): void {
    $position = Position::factory()->inactive()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('standard-tool-kits.store'), [
            'position_id' => $position->id,
            'name' => 'Lista para cargo inativo',
        ])
        ->assertInvalid(['position_id']);
});

it('requires active tool types for standard tool kit items', function (): void {
    $kit = StandardToolKit::factory()->create();
    $toolType = ToolType::factory()->inactive()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('standard-tool-kits.items.store', $kit), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
        ])
        ->assertInvalid(['tool_type_id']);
});

it('requires item quantity to be greater than zero', function (): void {
    $kit = StandardToolKit::factory()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('standard-tool-kits.items.store', $kit), [
            'tool_type_id' => $toolType->id,
            'quantity' => 0,
        ])
        ->assertInvalid(['quantity']);
});

it('does not allow duplicate tool types inside the same standard kit', function (): void {
    $kit = StandardToolKit::factory()->create();
    $toolType = ToolType::factory()->create();

    StandardToolKitItem::factory()->create([
        'standard_tool_kit_id' => $kit->id,
        'tool_type_id' => $toolType->id,
    ]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('standard-tool-kits.items.store', $kit), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
        ])
        ->assertInvalid(['tool_type_id']);
});

it('can deactivate a standard tool kit', function (): void {
    $kit = StandardToolKit::factory()->create([
        'active' => true,
        'is_primary' => true,
    ]);

    $this
        ->actingAs(User::factory()->manager()->create())
        ->patch(route('standard-tool-kits.deactivate', $kit))
        ->assertRedirect(route('standard-tool-kits.show', $kit));

    expect($kit->refresh())
        ->active->toBeFalse()
        ->is_primary->toBeFalse();
});

it('keeps only one active primary standard kit per position', function (): void {
    $position = Position::factory()->create();
    $firstKit = StandardToolKit::factory()->create([
        'position_id' => $position->id,
        'active' => true,
        'is_primary' => true,
    ]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('standard-tool-kits.store'), [
            'position_id' => $position->id,
            'name' => 'Nova lista principal',
            'is_primary' => true,
        ])
        ->assertRedirect(route('standard-tool-kits.index'));

    expect($firstKit->refresh()->is_primary)->toBeFalse();
});

it('enforces only one active primary standard kit per position at database level', function (): void {
    $position = Position::factory()->create();

    StandardToolKit::factory()->create([
        'position_id' => $position->id,
        'active' => true,
        'is_primary' => true,
    ]);

    StandardToolKit::factory()->create([
        'position_id' => $position->id,
        'active' => false,
        'is_primary' => true,
    ]);

    StandardToolKit::factory()->create([
        'position_id' => $position->id,
        'active' => true,
        'is_primary' => false,
    ]);

    expect(fn () => StandardToolKit::factory()->create([
        'position_id' => $position->id,
        'active' => true,
        'is_primary' => true,
    ]))->toThrow(QueryException::class);
});
