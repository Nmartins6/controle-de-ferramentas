<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolDelivery;
use App\Models\ToolDeliveryItem;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->withoutVite();
});

it('allows the delivery owner maintainer to confirm receipt', function (): void {
    Carbon::setTestNow('2026-07-06 14:20:00');

    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    ToolDeliveryItem::factory()->create([
        'tool_delivery_id' => $delivery->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
    ]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.confirm', $delivery))
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    expect($delivery->refresh())
        ->status->toBe('confirmed')
        ->confirmed_by_user_id->toBe($user->id)
        ->confirmed_at->toDateTimeString()->toBe('2026-07-06 14:20:00')
        ->and($delivery->employeeProfile->tool_code)->toBe('18D');
});

it('prevents other maintainers from confirming someone else delivery', function (): void {
    $owner = User::factory()->maintainer()->create();
    $ownerEmployee = EmployeeProfile::factory()->create(['user_id' => $owner->id]);
    $otherMaintainer = User::factory()->maintainer()->create();
    EmployeeProfile::factory()->create(['user_id' => $otherMaintainer->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $ownerEmployee->id]);

    $this
        ->actingAs($otherMaintainer)
        ->patch(route('tool-deliveries.confirm', $delivery))
        ->assertForbidden();
});

it('prevents admin manager and pcm from confirming in place of the maintainer', function (): void {
    $employee = EmployeeProfile::factory()->create();

    foreach ([User::factory()->admin()->create(), User::factory()->manager()->create(), User::factory()->pcm()->create()] as $user) {
        $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

        $this
            ->actingAs($user)
            ->patch(route('tool-deliveries.confirm', $delivery))
            ->assertForbidden();

        expect($delivery->refresh()->status)->toBe('pending_confirmation');
    }
});

it('allows only pending deliveries to be confirmed', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);

    foreach ([
        ToolDelivery::factory()->cancelled()->create(['employee_profile_id' => $employee->id]),
        ToolDelivery::factory()->confirmed()->create(['employee_profile_id' => $employee->id]),
        ToolDelivery::factory()->refused()->create(['employee_profile_id' => $employee->id]),
    ] as $delivery) {
        $this
            ->actingAs($user)
            ->patch(route('tool-deliveries.confirm', $delivery))
            ->assertForbidden();
    }
});

it('creates an updated individual list when confirming without an active list', function (): void {
    Carbon::setTestNow('2026-07-06 15:00:00');

    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();

    ToolDeliveryItem::factory()->create([
        'tool_delivery_id' => $delivery->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 1,
    ]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.confirm', $delivery))
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    $list = EmployeeToolList::query()->where('employee_profile_id', $employee->id)->first();

    expect($list)->not->toBeNull()
        ->and($list->status)->toBe('updated')
        ->and($list->active)->toBeTrue()
        ->and($list->last_reviewed_at->toDateTimeString())->toBe('2026-07-06 15:00:00')
        ->and($list->review_due_at)->toBeNull();
});

it('adds delivered items to the individual list with good condition and no tool code', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);
    $toolTypes = ToolType::factory()->count(2)->create();

    ToolDeliveryItem::factory()->create([
        'tool_delivery_id' => $delivery->id,
        'tool_type_id' => $toolTypes[0]->id,
        'quantity' => 1,
    ]);
    ToolDeliveryItem::factory()->create([
        'tool_delivery_id' => $delivery->id,
        'tool_type_id' => $toolTypes[1]->id,
        'quantity' => 3,
    ]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.confirm', $delivery))
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    $list = EmployeeToolList::query()->where('employee_profile_id', $employee->id)->firstOrFail();

    expect($list->items)->toHaveCount(2)
        ->and($list->items->pluck('condition')->unique()->values()->all())->toBe(['good'])
        ->and($list->items->first()->getAttributes())->not->toHaveKey('tool_code')
        ->and($list->employeeProfile->tool_code)->toBe('18D');
});

it('sums quantity when delivered tool type already exists and keeps condition', function (): void {
    Carbon::setTestNow('2026-07-06 16:10:00');

    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $list = EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'status' => 'outdated',
        'review_due_at' => '2026-08-01',
    ]);
    $toolType = ToolType::factory()->create();
    $existingItem = EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $list->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
        'condition' => 'worn',
    ]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

    ToolDeliveryItem::factory()->create([
        'tool_delivery_id' => $delivery->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 3,
    ]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.confirm', $delivery))
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    expect($existingItem->refresh())
        ->quantity->toBe('5.00')
        ->condition->toBe('worn')
        ->and($list->refresh())
        ->status->toBe('updated')
        ->last_reviewed_at->toDateTimeString()->toBe('2026-07-06 16:10:00')
        ->review_due_at->toBeNull();
});

it('allows the delivery owner maintainer to refuse receipt with a reason', function (): void {
    Carbon::setTestNow('2026-07-06 17:30:00');

    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.refuse', $delivery), [
            'refusal_reason' => 'Ferramenta entregue nao corresponde ao solicitado.',
        ])
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    expect($delivery->refresh())
        ->status->toBe('refused')
        ->refused_by_user_id->toBe($user->id)
        ->refused_at->toDateTimeString()->toBe('2026-07-06 17:30:00')
        ->refusal_reason->toBe('Ferramenta entregue nao corresponde ao solicitado.');
});

it('prevents other maintainers from refusing someone else delivery', function (): void {
    $owner = User::factory()->maintainer()->create();
    $ownerEmployee = EmployeeProfile::factory()->create(['user_id' => $owner->id]);
    $otherMaintainer = User::factory()->maintainer()->create();
    EmployeeProfile::factory()->create(['user_id' => $otherMaintainer->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $ownerEmployee->id]);

    $this
        ->actingAs($otherMaintainer)
        ->patch(route('tool-deliveries.refuse', $delivery), [
            'refusal_reason' => 'Nao recebi.',
        ])
        ->assertForbidden();
});

it('prevents admin manager and pcm from refusing in place of the maintainer', function (): void {
    $employee = EmployeeProfile::factory()->create();

    foreach ([User::factory()->admin()->create(), User::factory()->manager()->create(), User::factory()->pcm()->create()] as $user) {
        $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

        $this
            ->actingAs($user)
            ->patch(route('tool-deliveries.refuse', $delivery), [
                'refusal_reason' => 'Nao recebido.',
            ])
            ->assertForbidden();

        expect($delivery->refresh()->status)->toBe('pending_confirmation');
    }
});

it('allows only pending deliveries to be refused', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);

    foreach ([
        ToolDelivery::factory()->cancelled()->create(['employee_profile_id' => $employee->id]),
        ToolDelivery::factory()->confirmed()->create(['employee_profile_id' => $employee->id]),
        ToolDelivery::factory()->refused()->create(['employee_profile_id' => $employee->id]),
    ] as $delivery) {
        $this
            ->actingAs($user)
            ->patch(route('tool-deliveries.refuse', $delivery), [
                'refusal_reason' => 'Nao recebido.',
            ])
            ->assertForbidden();
    }
});

it('requires a refusal reason', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.refuse', $delivery), [
            'refusal_reason' => '',
        ])
        ->assertInvalid(['refusal_reason']);
});

it('does not update the individual list when refusing receipt', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $list = EmployeeToolList::factory()->create(['employee_profile_id' => $employee->id]);
    $toolType = ToolType::factory()->create();
    $existingItem = EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $list->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 2,
    ]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);

    ToolDeliveryItem::factory()->create([
        'tool_delivery_id' => $delivery->id,
        'tool_type_id' => $toolType->id,
        'quantity' => 5,
    ]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.refuse', $delivery), [
            'refusal_reason' => 'Nao recebi estes itens.',
        ])
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    expect($existingItem->refresh()->quantity)->toBe('2.00')
        ->and($list->items()->count())->toBe(1);
});

it('does not alter the linked tool request when confirming receipt', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create(['user_id' => $user->id]);
    $request = ToolRequest::factory()->approved()->create(['employee_profile_id' => $employee->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create([
        'employee_profile_id' => $employee->id,
        'tool_request_id' => $request->id,
    ]);

    ToolDeliveryItem::factory()->create(['tool_delivery_id' => $delivery->id]);

    $this
        ->actingAs($user)
        ->patch(route('tool-deliveries.confirm', $delivery))
        ->assertRedirect(route('tool-deliveries.show', $delivery));

    expect($request->refresh()->status)->toBe('approved');
});
