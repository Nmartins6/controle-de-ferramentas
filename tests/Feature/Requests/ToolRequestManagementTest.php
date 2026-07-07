<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->withoutVite();
});

function validToolRequestPayload(EmployeeProfile $employee, ToolType $toolType, array $overrides = []): array
{
    return array_replace([
        'employee_profile_id' => $employee->id,
        'reason' => 'new_tool',
        'notes' => 'Preciso desta ferramenta para rotina de manutencao.',
        'items' => [
            [
                'tool_type_id' => $toolType->id,
                'quantity' => 1,
                'notes' => 'Modelo comum atende.',
            ],
        ],
    ], $overrides);
}

it('allows maintainers to create tool requests only for themselves', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $otherEmployee = EmployeeProfile::factory()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($user)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType))
        ->assertRedirect();

    $request = ToolRequest::query()
        ->where('employee_profile_id', $employee->id)
        ->first();

    expect($request)->not->toBeNull()
        ->and($request->status)->toBe('pending')
        ->and($request->reason)->toBe('new_tool')
        ->and($request->requested_by_user_id)->toBe($user->id)
        ->and($request->getAttributes())->not->toHaveKey('tool_code');

    $item = $request->items()->first();

    expect($item)->not->toBeNull()
        ->and($item->quantity)->toBe('1.00')
        ->and($item->getAttributes())->not->toHaveKey('tool_code')
        ->and($request->employeeProfile->tool_code)->toBe('18D');

    $this
        ->actingAs($user)
        ->post(route('tool-requests.store'), validToolRequestPayload($otherEmployee, $toolType))
        ->assertInvalid(['employee_profile_id']);
});

it('allows admins and managers to create tool requests for active maintainers', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $employee = EmployeeProfile::factory()->create();
    $inactiveEmployee = EmployeeProfile::factory()->inactive()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($admin)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType))
        ->assertRedirect();

    expect(ToolRequest::query()->where('requested_by_user_id', $admin->id)->exists())->toBeTrue();

    $this
        ->actingAs($manager)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType, [
            'reason' => 'replacement',
        ]))
        ->assertRedirect();

    expect(ToolRequest::query()->where('requested_by_user_id', $manager->id)->exists())->toBeTrue();

    $this
        ->actingAs($manager)
        ->post(route('tool-requests.store'), validToolRequestPayload($inactiveEmployee, $toolType))
        ->assertInvalid(['employee_profile_id']);
});

it('prevents pcm users from creating approving or rejecting tool requests', function (): void {
    $pcm = User::factory()->pcm()->create();
    $employee = EmployeeProfile::factory()->create();
    $toolType = ToolType::factory()->create();
    $request = ToolRequest::factory()->pending()->create();

    $this
        ->actingAs($pcm)
        ->get(route('tool-requests.index'))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->get(route('tool-requests.show', $request))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-requests.approve', $request))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-requests.reject', $request), [
            'review_notes' => 'Sem estoque no momento.',
        ])
        ->assertForbidden();
});

it('allows maintainers to view only their own tool requests', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $ownRequest = ToolRequest::factory()->create(['employee_profile_id' => $employee->id]);
    $otherRequest = ToolRequest::factory()->create();

    $this
        ->actingAs($user)
        ->get(route('tool-requests.index'))
        ->assertOk()
        ->assertSee('18D')
        ->assertDontSee($otherRequest->employeeProfile->tool_code);

    $this
        ->actingAs($user)
        ->get(route('tool-requests.show', $ownRequest))
        ->assertOk();

    $this
        ->actingAs($user)
        ->get(route('tool-requests.show', $otherRequest))
        ->assertForbidden();
});

it('allows admins to view all tool requests and managers to view their team requests', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $otherEmployee = employeeProfileForManager($otherManager, ['tool_code' => '22A']);
    $first = ToolRequest::factory()->create(['employee_profile_id' => $otherEmployee->id]);
    $ownEmployee = employeeProfileForManager($manager, ['tool_code' => '18D']);
    $second = ToolRequest::factory()->create(['employee_profile_id' => $ownEmployee->id]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->get(route('tool-requests.index'))
        ->assertOk()
        ->assertSee($first->employeeProfile->tool_code)
        ->assertSee($second->employeeProfile->tool_code);

    $this
        ->actingAs($manager)
        ->get(route('tool-requests.show', $second))
        ->assertOk();

    $this
        ->actingAs($manager)
        ->get(route('tool-requests.show', $first))
        ->assertForbidden();
});

it('validates request items and prevents duplicated tool types', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = EmployeeProfile::factory()->create();
    $toolType = ToolType::factory()->create();
    $inactiveToolType = ToolType::factory()->inactive()->create();

    $this
        ->actingAs($manager)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType, [
            'items' => [],
        ]))
        ->assertInvalid(['items']);

    $this
        ->actingAs($manager)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $inactiveToolType))
        ->assertInvalid(['items.0.tool_type_id']);

    $this
        ->actingAs($manager)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType, [
            'items' => [
                [
                    'tool_type_id' => $toolType->id,
                    'quantity' => 0,
                    'notes' => null,
                ],
            ],
        ]))
        ->assertInvalid(['items.0.quantity']);

    $this
        ->actingAs($manager)
        ->post(route('tool-requests.store'), validToolRequestPayload($employee, $toolType, [
            'items' => [
                [
                    'tool_type_id' => $toolType->id,
                    'quantity' => 1,
                    'notes' => null,
                ],
                [
                    'tool_type_id' => $toolType->id,
                    'quantity' => 2,
                    'notes' => null,
                ],
            ],
        ]))
        ->assertInvalid(['items']);
});

it('allows admins and managers to approve pending tool requests', function (): void {
    Carbon::setTestNow('2026-07-05 09:15:00');

    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $adminRequest = ToolRequest::factory()->pending()->create();
    $managerRequest = ToolRequest::factory()->pending()->create();
    $alreadyApproved = ToolRequest::factory()->approved()->create();

    $this
        ->actingAs($admin)
        ->patch(route('tool-requests.approve', $adminRequest))
        ->assertRedirect(route('tool-requests.show', $adminRequest));

    expect($adminRequest->refresh())
        ->status->toBe('approved')
        ->reviewed_by_user_id->toBe($admin->id)
        ->reviewed_at->toDateTimeString()->toBe('2026-07-05 09:15:00');

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.approve', $managerRequest))
        ->assertRedirect(route('tool-requests.show', $managerRequest));

    expect($managerRequest->refresh())
        ->status->toBe('approved')
        ->reviewed_by_user_id->toBe($manager->id);

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.approve', $alreadyApproved))
        ->assertForbidden();
});

it('allows admins and managers to reject pending tool requests with review notes', function (): void {
    Carbon::setTestNow('2026-07-05 11:40:00');

    $manager = User::factory()->manager()->create();
    $request = ToolRequest::factory()->pending()->create();

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.reject', $request), [
            'review_notes' => '',
        ])
        ->assertInvalid(['review_notes']);

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.reject', $request), [
            'review_notes' => 'Compra sera avaliada no proximo lote.',
        ])
        ->assertRedirect(route('tool-requests.show', $request));

    expect($request->refresh())
        ->status->toBe('rejected')
        ->reviewed_by_user_id->toBe($manager->id)
        ->reviewed_at->toDateTimeString()->toBe('2026-07-05 11:40:00')
        ->review_notes->toBe('Compra sera avaliada no proximo lote.');
});

it('allows maintainers to cancel only their own pending requests', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $ownRequest = ToolRequest::factory()->pending()->create(['employee_profile_id' => $employee->id]);
    $otherRequest = ToolRequest::factory()->pending()->create();
    $approvedRequest = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);

    $this
        ->actingAs($user)
        ->patch(route('tool-requests.cancel', $otherRequest))
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->patch(route('tool-requests.cancel', $approvedRequest))
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->patch(route('tool-requests.cancel', $ownRequest))
        ->assertRedirect(route('tool-requests.show', $ownRequest));

    expect($ownRequest->refresh()->status)->toBe('cancelled');
});

it('does not update the individual tool list when a request is approved', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $request = ToolRequest::factory()->pending()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    $request->items()->create([
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
        'notes' => 'Apenas solicitada.',
    ]);

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.approve', $request))
        ->assertRedirect(route('tool-requests.show', $request));

    expect($list->items()->count())->toBe(0);
});
