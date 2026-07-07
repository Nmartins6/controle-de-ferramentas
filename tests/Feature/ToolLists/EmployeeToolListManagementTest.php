<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->withoutVite();
});

it('allows admins and managers to create and manage employee tool lists', function (): void {
    Carbon::setTestNow('2026-07-04 10:30:00');

    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $employee = EmployeeProfile::factory()->create(['tool_code' => '18D']);
    $toolType = ToolType::factory()->create(['name' => 'Alicate Universal 8"']);

    $this
        ->actingAs($admin)
        ->post(route('employee-tool-lists.store'), [
            'employee_profile_id' => $employee->id,
            'notes' => 'Lista criada manualmente.',
        ])
        ->assertRedirect(route('employee-tool-lists.index'));

    $list = EmployeeToolList::query()
        ->where('employee_profile_id', $employee->id)
        ->first();

    expect($list)->not->toBeNull()
        ->and($list->status)->toBe('pending_initial_setup')
        ->and($list->active)->toBeTrue()
        ->and($list->notes)->toBe('Lista criada manualmente.');

    $this
        ->actingAs($manager)
        ->post(route('employee-tool-lists.items.store', $list), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
            'condition' => 'good',
            'notes' => 'Entregue no kit inicial.',
        ])
        ->assertRedirect(route('employee-tool-lists.show', $list));

    $item = $list->items()->where('tool_type_id', $toolType->id)->first();

    expect($item)->not->toBeNull()
        ->and($item->quantity)->toBe('1.00')
        ->and($item->condition)->toBe('good')
        ->and($item->notes)->toBe('Entregue no kit inicial.');

    $this
        ->actingAs($manager)
        ->patch(route('employee-tool-lists.items.update', [$list, $item]), [
            'tool_type_id' => $toolType->id,
            'quantity' => 2,
            'condition' => 'worn',
            'notes' => 'Atualizado em revisao.',
        ])
        ->assertRedirect(route('employee-tool-lists.show', $list));

    expect($item->refresh())
        ->quantity->toBe('2.00')
        ->condition->toBe('worn')
        ->notes->toBe('Atualizado em revisao.');

    $this
        ->actingAs($manager)
        ->patch(route('employee-tool-lists.mark-updated', $list))
        ->assertRedirect(route('employee-tool-lists.show', $list));

    expect($list->refresh())
        ->status->toBe('updated')
        ->last_reviewed_at->toDateTimeString()->toBe('2026-07-04 10:30:00');
});

it('allows pcm to view employee tool lists only', function (): void {
    $list = EmployeeToolList::factory()->create();
    $toolType = ToolType::factory()->create();
    $pcm = User::factory()->pcm()->create();

    $this
        ->actingAs($pcm)
        ->get(route('employee-tool-lists.index'))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->get(route('employee-tool-lists.show', $list))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->get(route('employee-tool-lists.create'))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->post(route('employee-tool-lists.store'), [
            'employee_profile_id' => $list->employee_profile_id,
        ])
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('employee-tool-lists.mark-updated', $list))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->post(route('employee-tool-lists.items.store', $list), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
            'condition' => 'good',
        ])
        ->assertForbidden();
});

it('allows maintainers to view only their own employee tool list', function (): void {
    $ownUser = User::factory()->maintainer()->create();
    $ownEmployee = EmployeeProfile::factory()->create(['user_id' => $ownUser->id]);
    $ownList = EmployeeToolList::factory()->create(['employee_profile_id' => $ownEmployee->id]);
    $otherList = EmployeeToolList::factory()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($ownUser)
        ->get(route('employee-tool-lists.index'))
        ->assertOk()
        ->assertDontSee($otherList->employeeProfile->tool_code);

    $this
        ->actingAs($ownUser)
        ->get(route('employee-tool-lists.show', $ownList))
        ->assertOk();

    $this
        ->actingAs($ownUser)
        ->get(route('employee-tool-lists.show', $otherList))
        ->assertForbidden();

    $this
        ->actingAs($ownUser)
        ->post(route('employee-tool-lists.items.store', $ownList), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
            'condition' => 'good',
        ])
        ->assertForbidden();

    $this
        ->actingAs($ownUser)
        ->patch(route('employee-tool-lists.mark-updated', $ownList))
        ->assertForbidden();
});

it('does not allow creating a list for an inactive maintainer', function (): void {
    $employee = EmployeeProfile::factory()->inactive()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('employee-tool-lists.store'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertInvalid(['employee_profile_id']);
});

it('allows only one active individual list per maintainer', function (): void {
    $employee = EmployeeProfile::factory()->create();

    EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'active' => true,
    ]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('employee-tool-lists.store'), [
            'employee_profile_id' => $employee->id,
        ])
        ->assertInvalid(['employee_profile_id']);
});

it('enforces only one active individual list per maintainer at database level', function (): void {
    $employee = EmployeeProfile::factory()->create();

    EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'active' => true,
    ]);

    EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'active' => false,
    ]);

    expect(fn () => EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'active' => true,
    ]))->toThrow(QueryException::class);
});

it('requires active tool types for employee list items', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->inactive()->create();

    $this
        ->actingAs($manager)
        ->post(route('employee-tool-lists.items.store', $list), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
            'condition' => 'good',
        ])
        ->assertInvalid(['tool_type_id']);
});

it('requires item quantity to be greater than zero', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($manager)
        ->post(route('employee-tool-lists.items.store', $list), [
            'tool_type_id' => $toolType->id,
            'quantity' => 0,
            'condition' => 'good',
        ])
        ->assertInvalid(['quantity']);
});

it('does not allow duplicate tool types inside the same employee list', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $list->id,
        'tool_type_id' => $toolType->id,
    ]);

    $this
        ->actingAs($manager)
        ->post(route('employee-tool-lists.items.store', $list), [
            'tool_type_id' => $toolType->id,
            'quantity' => 1,
            'condition' => 'good',
        ])
        ->assertInvalid(['tool_type_id']);
});

it('marks a list as outdated with a review due date', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->updated()->create(['employee_profile_id' => $employee->id]);

    $this
        ->actingAs($manager)
        ->patch(route('employee-tool-lists.mark-outdated', $list), [
            'review_due_at' => '2026-08-15',
        ])
        ->assertRedirect(route('employee-tool-lists.show', $list));

    expect($list->refresh())
        ->status->toBe('outdated')
        ->review_due_at->toDateString()->toBe('2026-08-15');
});
