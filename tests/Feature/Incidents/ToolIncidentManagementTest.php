<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolIncident;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->withoutVite();
});

function validToolIncidentPayload(EmployeeProfile $employee, array $overrides = []): array
{
    return array_replace([
        'employee_profile_id' => $employee->id,
        'tool_type_id' => null,
        'employee_tool_list_item_id' => null,
        'type' => 'damaged',
        'description' => 'Ferramenta apresentou problema durante a rotina.',
    ], $overrides);
}

it('allows maintainers to create incidents only for themselves', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $otherEmployee = EmployeeProfile::factory()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($user)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'tool_type_id' => $toolType->id,
        ]))
        ->assertRedirect();

    $incident = ToolIncident::query()
        ->where('employee_profile_id', $employee->id)
        ->first();

    expect($incident)->not->toBeNull()
        ->and($incident->status)->toBe('open')
        ->and($incident->reported_by_user_id)->toBe($user->id)
        ->and($incident->type)->toBe('damaged')
        ->and($incident->getAttributes())->not->toHaveKey('tool_code')
        ->and($incident->employeeProfile->tool_code)->toBe('18D');

    $this
        ->actingAs($user)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($otherEmployee))
        ->assertInvalid(['employee_profile_id']);
});

it('allows admins and managers to create incidents for active maintainers', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $employee = EmployeeProfile::factory()->create();
    $inactiveEmployee = EmployeeProfile::factory()->inactive()->create();

    $this
        ->actingAs($admin)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'type' => 'lost',
        ]))
        ->assertRedirect();

    expect(ToolIncident::query()->where('reported_by_user_id', $admin->id)->exists())->toBeTrue();

    $this
        ->actingAs($manager)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'type' => 'replacement_needed',
        ]))
        ->assertRedirect();

    expect(ToolIncident::query()->where('reported_by_user_id', $manager->id)->exists())->toBeTrue();

    $this
        ->actingAs($manager)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($inactiveEmployee))
        ->assertInvalid(['employee_profile_id']);
});

it('allows pcm to view incidents but not create resolve or cancel them', function (): void {
    $pcm = User::factory()->pcm()->create();
    $employee = EmployeeProfile::factory()->create();
    $incident = ToolIncident::factory()->open()->create();

    $this
        ->actingAs($pcm)
        ->get(route('tool-incidents.index'))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->get(route('tool-incidents.show', $incident))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-incidents.resolve', $incident), [
            'resolution_notes' => 'Resolvido.',
        ])
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-incidents.cancel', $incident))
        ->assertForbidden();
});

it('allows maintainers to view only their own incidents', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $ownIncident = ToolIncident::factory()->create(['employee_profile_id' => $employee->id]);
    $otherIncident = ToolIncident::factory()->create();

    $this
        ->actingAs($user)
        ->get(route('tool-incidents.index'))
        ->assertOk()
        ->assertSee('18D')
        ->assertDontSee($otherIncident->employeeProfile->tool_code);

    $this
        ->actingAs($user)
        ->get(route('tool-incidents.show', $ownIncident))
        ->assertOk();

    $this
        ->actingAs($user)
        ->get(route('tool-incidents.show', $otherIncident))
        ->assertForbidden();
});

it('allows admins to view all incidents and managers to view their team incidents', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $otherEmployee = employeeProfileForManager($otherManager, ['tool_code' => '22A']);
    $first = ToolIncident::factory()->create(['employee_profile_id' => $otherEmployee->id]);
    $ownEmployee = employeeProfileForManager($manager, ['tool_code' => '18D']);
    $second = ToolIncident::factory()->create(['employee_profile_id' => $ownEmployee->id]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->get(route('tool-incidents.index'))
        ->assertOk()
        ->assertSee($first->employeeProfile->tool_code)
        ->assertSee($second->employeeProfile->tool_code);

    $this
        ->actingAs($manager)
        ->get(route('tool-incidents.show', $second))
        ->assertOk();

    $this
        ->actingAs($manager)
        ->get(route('tool-incidents.show', $first))
        ->assertForbidden();
});

it('requires a description', function (): void {
    $employee = EmployeeProfile::factory()->create();

    $this
        ->actingAs(User::factory()->manager()->create())
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'description' => '',
        ]))
        ->assertInvalid(['description']);
});

it('requires list items to belong to the same maintainer and match the tool type when informed', function (): void {
    $employee = EmployeeProfile::factory()->create();
    $otherEmployee = EmployeeProfile::factory()->create();
    $ownList = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $otherList = EmployeeToolList::factory()->create(['employee_profile_id' => $otherEmployee->id]);
    $toolType = ToolType::factory()->create();
    $otherToolType = ToolType::factory()->create();
    $ownItem = EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $ownList->id,
        'tool_type_id' => $toolType->id,
    ]);
    $otherItem = EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $otherList->id,
        'tool_type_id' => $toolType->id,
    ]);

    $manager = User::factory()->manager()->create();

    $this
        ->actingAs($manager)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'tool_type_id' => $toolType->id,
            'employee_tool_list_item_id' => $ownItem->id,
        ]))
        ->assertRedirect();

    $this
        ->actingAs($manager)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'employee_tool_list_item_id' => $otherItem->id,
        ]))
        ->assertInvalid(['employee_tool_list_item_id']);

    $this
        ->actingAs($manager)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'tool_type_id' => $otherToolType->id,
            'employee_tool_list_item_id' => $ownItem->id,
        ]))
        ->assertInvalid(['tool_type_id']);
});

it('allows admins and managers to mark incidents as in review', function (): void {
    $manager = User::factory()->manager()->create();
    $adminIncident = ToolIncident::factory()->open()->create();
    $managerEmployee = employeeProfileForManager($manager);
    $managerIncident = ToolIncident::factory()->open()->create(['employee_profile_id' => $managerEmployee->id]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->patch(route('tool-incidents.mark-in-review', $adminIncident))
        ->assertRedirect(route('tool-incidents.show', $adminIncident));

    expect($adminIncident->refresh()->status)->toBe('in_review');

    $this
        ->actingAs($manager)
        ->patch(route('tool-incidents.mark-in-review', $managerIncident))
        ->assertRedirect(route('tool-incidents.show', $managerIncident));

    expect($managerIncident->refresh()->status)->toBe('in_review');
});

it('allows admins and managers to resolve incidents with notes', function (): void {
    Carbon::setTestNow('2026-07-06 18:40:00');

    $manager = User::factory()->manager()->create();
    $incident = ToolIncident::factory()->inReview()->create();

    $this
        ->actingAs($manager)
        ->patch(route('tool-incidents.resolve', $incident), [
            'resolution_notes' => '',
        ])
        ->assertInvalid(['resolution_notes']);

    $this
        ->actingAs($manager)
        ->patch(route('tool-incidents.resolve', $incident), [
            'resolution_notes' => 'Ferramenta substituida por fluxo separado.',
        ])
        ->assertRedirect(route('tool-incidents.show', $incident));

    expect($incident->refresh())
        ->status->toBe('resolved')
        ->resolved_by_user_id->toBe($manager->id)
        ->resolved_at->toDateTimeString()->toBe('2026-07-06 18:40:00')
        ->resolution_notes->toBe('Ferramenta substituida por fluxo separado.');
});

it('allows maintainers to cancel only their own open incidents', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $ownIncident = ToolIncident::factory()->open()->create(['employee_profile_id' => $employee->id]);
    $otherIncident = ToolIncident::factory()->open()->create();
    $resolvedIncident = ToolIncident::factory()->resolved()->create(['employee_profile_id' => $employee->id]);

    $this
        ->actingAs($user)
        ->patch(route('tool-incidents.cancel', $otherIncident))
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->patch(route('tool-incidents.cancel', $resolvedIncident))
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->patch(route('tool-incidents.cancel', $ownIncident))
        ->assertRedirect(route('tool-incidents.show', $ownIncident));

    expect($ownIncident->refresh())
        ->status->toBe('cancelled')
        ->cancelled_at->not->toBeNull();
});

it('does not allow resolving cancelled incidents', function (): void {
    $incident = ToolIncident::factory()->cancelled()->create();

    $this
        ->actingAs(User::factory()->manager()->create())
        ->patch(route('tool-incidents.resolve', $incident), [
            'resolution_notes' => 'Tentativa invalida.',
        ])
        ->assertForbidden();
});

it('does not alter the individual list or its items when creating or resolving an incident', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'status' => 'updated',
        'review_due_at' => null,
    ]);
    $toolType = ToolType::factory()->create();
    $item = EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $list->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
        'condition' => 'good',
    ]);
    $this
        ->actingAs($manager)
        ->post(route('tool-incidents.store'), validToolIncidentPayload($employee, [
            'tool_type_id' => $toolType->id,
            'employee_tool_list_item_id' => $item->id,
        ]))
        ->assertRedirect();

    $incident = ToolIncident::query()->latest('id')->firstOrFail();

    $this
        ->actingAs($manager)
        ->patch(route('tool-incidents.resolve', $incident), [
            'resolution_notes' => 'Resolvido sem alteracao automatica da lista.',
        ])
        ->assertRedirect(route('tool-incidents.show', $incident));

    expect($list->refresh())
        ->status->toBe('updated')
        ->review_due_at->toBeNull()
        ->and($item->refresh())
        ->quantity->toBe('2.00')
        ->condition->toBe('good');
});
