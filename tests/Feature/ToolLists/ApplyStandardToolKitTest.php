<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\Position;
use App\Models\StandardToolKit;
use App\Models\StandardToolKitItem;
use App\Models\ToolType;
use App\Models\User;

beforeEach(function (): void {
    $this->withoutVite();
});

it('allows admins and managers to apply the primary standard kit to an employee list', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $position = Position::factory()->create();
    $employee = EmployeeProfile::factory()->create([
        'position_id' => $position->id,
        'tool_code' => '18D',
    ]);
    $toolType = ToolType::factory()->create();
    $standardKit = StandardToolKit::factory()->primary()->create([
        'position_id' => $position->id,
    ]);

    StandardToolKitItem::factory()->create([
        'standard_tool_kit_id' => $standardKit->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
    ]);

    $this
        ->actingAs($admin)
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertRedirect(route('employee-tool-lists.show', EmployeeToolList::query()->first()));

    $list = EmployeeToolList::query()
        ->where('employee_profile_id', $employee->id)
        ->first();

    expect($list)->not->toBeNull()
        ->and($list->status)->toBe('pending_initial_setup')
        ->and($list->employeeProfile->tool_code)->toBe('18D');

    $item = $list->items()->where('tool_type_id', $toolType->id)->first();

    expect($item)->not->toBeNull()
        ->and($item->quantity)->toBe('2.00')
        ->and($item->condition)->toBe('good')
        ->and($item->getAttributes())->not->toHaveKey('tool_code');

    $this
        ->actingAs($manager)
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertRedirect(route('employee-tool-lists.show', $list));
});

it('prevents pcm and maintainers from applying standard kits', function (): void {
    $employee = EmployeeProfile::factory()->create();

    foreach ([User::factory()->pcm()->create(), User::factory()->maintainer()->create()] as $user) {
        $this
            ->actingAs($user)
            ->post(route('employee-tool-lists.apply-standard'), [
                'employee_profile_id' => $employee->id,
            ])
            ->assertForbidden();
    }
});

it('does not apply a standard kit to an inactive maintainer', function (): void {
    $employee = EmployeeProfile::factory()->inactive()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertInvalid(['employee_profile_id']);
});

it('returns a validation error when there is no active primary standard kit for the employee position', function (): void {
    $position = Position::factory()->create();
    $employee = EmployeeProfile::factory()->create(['position_id' => $position->id]);

    StandardToolKit::factory()->create([
        'position_id' => $position->id,
        'active' => true,
        'is_primary' => false,
    ]);

    $this
        ->actingAs(User::factory()->manager()->create())
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertInvalid(['employee_profile_id']);
});

it('creates an individual list when one does not exist and adds standard kit items', function (): void {
    $position = Position::factory()->create();
    $employee = EmployeeProfile::factory()->create(['position_id' => $position->id]);
    $standardKit = StandardToolKit::factory()->primary()->create(['position_id' => $position->id]);
    $toolTypes = ToolType::factory()->count(2)->create();

    StandardToolKitItem::factory()->create([
        'standard_tool_kit_id' => $standardKit->id,
        'tool_type_id' => $toolTypes[0]->id,
        'quantity' => 1,
    ]);
    StandardToolKitItem::factory()->create([
        'standard_tool_kit_id' => $standardKit->id,
        'tool_type_id' => $toolTypes[1]->id,
        'quantity' => 3,
    ]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertSessionHasNoErrors();

    $list = EmployeeToolList::query()->where('employee_profile_id', $employee->id)->first();

    expect($list)->not->toBeNull()
        ->and($list->items)->toHaveCount(2)
        ->and($list->items->pluck('condition')->unique()->values()->all())->toBe(['good']);
});

it('does not duplicate tool types and updates quantities when applied twice', function (): void {
    $position = Position::factory()->create();
    $employee = EmployeeProfile::factory()->create(['position_id' => $position->id]);
    $toolType = ToolType::factory()->create();
    $standardKit = StandardToolKit::factory()->primary()->create(['position_id' => $position->id]);

    StandardToolKitItem::factory()->create([
        'standard_tool_kit_id' => $standardKit->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
    ]);

    $user = User::factory()->manager()->create();

    $this
        ->actingAs($user)
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertSessionHasNoErrors();

    $standardKit->items()->first()->update(['quantity' => 5]);

    $this
        ->actingAs($user)
        ->post(route('employee-tool-lists.apply-standard'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertSessionHasNoErrors();

    $list = EmployeeToolList::query()->where('employee_profile_id', $employee->id)->first();

    expect($list->items()->where('tool_type_id', $toolType->id)->count())->toBe(1)
        ->and($list->items()->where('tool_type_id', $toolType->id)->first()->quantity)->toBe('5.00');
});
