<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\ToolDelivery;
use App\Models\ToolRequest;
use App\Models\ToolRequestItem;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->withoutVite();
});

function validToolDeliveryPayload(EmployeeProfile $employee, ToolType $toolType, array $overrides = []): array
{
    return array_replace([
        'employee_profile_id' => $employee->id,
        'tool_request_id' => null,
        'notes' => 'Entrega registrada pelo gestor.',
        'items' => [
            [
                'tool_type_id' => $toolType->id,
                'quantity' => 1,
                'notes' => 'Ferramenta entregue em boas condicoes.',
            ],
        ],
    ], $overrides);
}

it('allows admins and managers to create deliveries for active maintainers', function (): void {
    Carbon::setTestNow('2026-07-06 08:45:00');

    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $employee = EmployeeProfile::factory()->create(['tool_code' => '18D']);
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($admin)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType))
        ->assertRedirect();

    $delivery = ToolDelivery::query()
        ->where('employee_profile_id', $employee->id)
        ->first();

    expect($delivery)->not->toBeNull()
        ->and($delivery->status)->toBe('pending_confirmation')
        ->and($delivery->delivered_by_user_id)->toBe($admin->id)
        ->and($delivery->delivered_at->toDateTimeString())->toBe('2026-07-06 08:45:00')
        ->and($delivery->getAttributes())->not->toHaveKey('tool_code')
        ->and($delivery->employeeProfile->tool_code)->toBe('18D');

    $item = $delivery->items()->first();

    expect($item)->not->toBeNull()
        ->and($item->quantity)->toBe('1.00')
        ->and($item->getAttributes())->not->toHaveKey('tool_code');

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'items' => [
                [
                    'tool_type_id' => ToolType::factory()->create()->id,
                    'quantity' => 2,
                    'notes' => null,
                ],
            ],
        ]))
        ->assertRedirect();

    expect(ToolDelivery::query()->where('delivered_by_user_id', $manager->id)->exists())->toBeTrue();
});

it('allows pcm to view deliveries but not create or cancel them', function (): void {
    $pcm = User::factory()->pcm()->create();
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create();
    $employee = EmployeeProfile::factory()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($pcm)
        ->get(route('tool-deliveries.index'))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->get(route('tool-deliveries.show', $delivery))
        ->assertOk();

    $this
        ->actingAs($pcm)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-deliveries.cancel', $delivery))
        ->assertForbidden();
});

it('allows maintainers to view only their own deliveries and not create them', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $ownDelivery = ToolDelivery::factory()->create(['employee_profile_id' => $employee->id]);
    $otherDelivery = ToolDelivery::factory()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($user)
        ->get(route('tool-deliveries.index'))
        ->assertOk()
        ->assertSee('18D')
        ->assertDontSee($otherDelivery->employeeProfile->tool_code);

    $this
        ->actingAs($user)
        ->get(route('tool-deliveries.show', $ownDelivery))
        ->assertOk();

    $this
        ->actingAs($user)
        ->get(route('tool-deliveries.show', $otherDelivery))
        ->assertForbidden();

    $this
        ->actingAs($user)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType))
        ->assertForbidden();
});

it('does not allow creating a delivery for an inactive maintainer', function (): void {
    $employee = EmployeeProfile::factory()->inactive()->create();
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs(User::factory()->manager()->create())
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType))
        ->assertInvalid(['employee_profile_id']);
});

it('validates delivery items and prevents duplicated tool types', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = EmployeeProfile::factory()->create();
    $toolType = ToolType::factory()->create();
    $inactiveToolType = ToolType::factory()->inactive()->create();

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'items' => [],
        ]))
        ->assertInvalid(['items']);

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $inactiveToolType))
        ->assertInvalid(['items.0.tool_type_id']);

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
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
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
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

it('creates deliveries from approved requests only', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $approvedRequest = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);
    $pendingRequest = ToolRequest::factory()->pending()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    ToolRequestItem::factory()->create([
        'tool_request_id' => $approvedRequest->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 1,
    ]);

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'tool_request_id' => $approvedRequest->id,
        ]))
        ->assertRedirect();

    expect(ToolDelivery::query()->where('tool_request_id', $approvedRequest->id)->exists())->toBeTrue();

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'tool_request_id' => $pendingRequest->id,
        ]))
        ->assertInvalid(['tool_request_id']);
});

it('does not allow a linked delivery to include a tool type outside the approved request', function (): void {
    $employee = EmployeeProfile::factory()->create();
    $request = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);
    $requestedToolType = ToolType::factory()->create();
    $otherToolType = ToolType::factory()->create();

    ToolRequestItem::factory()->create([
        'tool_request_id' => $request->id,
        'tool_type_id' => $requestedToolType->id,
        'quantity' => 2,
    ]);

    $this
        ->actingAs(User::factory()->manager()->create())
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $otherToolType, [
            'tool_request_id' => $request->id,
        ]))
        ->assertInvalid(['items.0.tool_type_id']);

    expect(ToolDelivery::query()->where('tool_request_id', $request->id)->exists())->toBeFalse();
});

it('does not allow a linked delivery quantity above the approved request quantity', function (): void {
    $employee = EmployeeProfile::factory()->create();
    $request = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    ToolRequestItem::factory()->create([
        'tool_request_id' => $request->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
    ]);

    $this
        ->actingAs(User::factory()->manager()->create())
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'tool_request_id' => $request->id,
            'items' => [
                [
                    'tool_type_id' => $toolType->id,
                    'quantity' => 3,
                    'notes' => null,
                ],
            ],
        ]))
        ->assertInvalid(['items.0.quantity']);

    expect(ToolDelivery::query()->where('tool_request_id', $request->id)->exists())->toBeFalse();
});

it('allows a linked delivery with partial quantity from the approved request', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $request = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    ToolRequestItem::factory()->create([
        'tool_request_id' => $request->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 3,
    ]);

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'tool_request_id' => $request->id,
            'items' => [
                [
                    'tool_type_id' => $toolType->id,
                    'quantity' => 1,
                    'notes' => null,
                ],
            ],
        ]))
        ->assertRedirect();

    $delivery = ToolDelivery::query()
        ->where('tool_request_id', $request->id)
        ->firstOrFail();

    expect($delivery->items()->first()->quantity)->toBe('1.00');
});

it('keeps manual deliveries without a linked request available', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType))
        ->assertRedirect();

    expect(ToolDelivery::query()
        ->where('employee_profile_id', $employee->id)
        ->whereNull('tool_request_id')
        ->exists())->toBeTrue();
});

it('requires deliveries created from requests to use the request employee', function (): void {
    $requestEmployee = EmployeeProfile::factory()->create();
    $otherEmployee = EmployeeProfile::factory()->create();
    $request = ToolRequest::factory()->approved()->create(['employee_profile_id' => $requestEmployee->id]);
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($otherEmployee, $toolType, [
            'tool_request_id' => $request->id,
        ]))
        ->assertInvalid(['employee_profile_id']);
});

it('does not update the individual tool list or mark the request as delivered when creating a delivery', function (): void {
    $employee = EmployeeProfile::factory()->create();
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $request = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    ToolRequestItem::factory()->create([
        'tool_request_id' => $request->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
    ]);

    $this
        ->actingAs(User::factory()->manager()->create())
        ->post(route('tool-deliveries.store'), validToolDeliveryPayload($employee, $toolType, [
            'tool_request_id' => $request->id,
            'items' => [
                [
                    'tool_type_id' => $toolType->id,
                    'quantity' => 2,
                    'notes' => null,
                ],
            ],
        ]))
        ->assertRedirect();

    expect($list->items()->count())->toBe(0)
        ->and($request->refresh()->status)->toBe('approved');
});

it('allows admins and managers to cancel pending deliveries only', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $adminDelivery = ToolDelivery::factory()->pendingConfirmation()->create();
    $managerDelivery = ToolDelivery::factory()->pendingConfirmation()->create();
    $cancelledDelivery = ToolDelivery::factory()->cancelled()->create();

    $this
        ->actingAs($admin)
        ->patch(route('tool-deliveries.cancel', $adminDelivery))
        ->assertRedirect(route('tool-deliveries.show', $adminDelivery));

    expect($adminDelivery->refresh()->status)->toBe('cancelled');

    $this
        ->actingAs($manager)
        ->patch(route('tool-deliveries.cancel', $managerDelivery))
        ->assertRedirect(route('tool-deliveries.show', $managerDelivery));

    expect($managerDelivery->refresh()->status)->toBe('cancelled');

    $this
        ->actingAs($manager)
        ->patch(route('tool-deliveries.cancel', $cancelledDelivery))
        ->assertForbidden();
});

it('does not update the individual tool list when cancelling a delivery', function (): void {
    $manager = User::factory()->manager()->create();
    $employee = employeeProfileForManager($manager);
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

    $this
        ->actingAs($manager)
        ->patch(route('tool-deliveries.cancel', $delivery))
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    expect($list->items()->count())->toBe(0);
});
