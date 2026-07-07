<?php

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\MaintenanceTeam;
use App\Models\Position;
use App\Models\ToolDelivery;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->withoutVite();
});

function validScopedToolDeliveryPayload(EmployeeProfile $employee, ToolType $toolType, array $overrides = []): array
{
    return array_replace([
        'employee_profile_id' => $employee->id,
        'tool_request_id' => null,
        'notes' => 'Entrega registrada pelo gestor.',
        'items' => [
            [
                'tool_type_id' => $toolType->id,
                'quantity' => 1,
                'notes' => null,
            ],
        ],
    ], $overrides);
}

it('allows admins to view all teams and maintainers while managers see only their own team', function (): void {
    $admin = User::factory()->admin()->create();
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager, ['tool_code' => '18D']);
    $otherEmployee = employeeProfileForManager($otherManager, ['tool_code' => '22A']);

    $this
        ->actingAs($admin)
        ->get(route('employees.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Employees/Index')
            ->has('employees', 2));

    $this
        ->actingAs($manager)
        ->get(route('employees.index'))
        ->assertOk()
        ->assertSee('18D')
        ->assertDontSee('22A')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Employees/Index')
            ->has('employees', 1)
            ->where('employees.0.id', $ownEmployee->id));

    expect($otherEmployee->maintenance_team_id)->not->toBe($ownEmployee->maintenance_team_id);
});

it('prevents managers from accessing or editing maintainers from another team by direct url', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager);
    $otherEmployee = employeeProfileForManager($otherManager);

    $this
        ->actingAs($manager)
        ->get(route('employees.show', $ownEmployee))
        ->assertOk();

    $this
        ->actingAs($manager)
        ->get(route('employees.show', $otherEmployee))
        ->assertForbidden();

    $this
        ->actingAs($manager)
        ->get(route('employees.edit', $otherEmployee))
        ->assertForbidden();

    $this
        ->actingAs($manager)
        ->patch(route('employees.update', $otherEmployee), [
            'position_id' => $otherEmployee->position_id,
            'maintenance_team_id' => $otherEmployee->maintenance_team_id,
            'active' => true,
            'notes' => 'Tentativa fora da equipe.',
        ])
        ->assertForbidden();

    $this
        ->actingAs($manager)
        ->patch(route('employees.deactivate', $otherEmployee))
        ->assertForbidden();
});

it('prevents managers from creating maintainers for another team', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $otherTeam = maintenanceTeamForManager($otherManager);
    $position = Position::factory()->create();

    $this
        ->actingAs($manager)
        ->from(route('employees.create'))
        ->post(route('employees.store'), [
            'name' => 'Outro Time',
            'email' => 'outro.time@example.com',
            'password' => 'initial-password',
            'password_confirmation' => 'initial-password',
            'position_id' => $position->id,
            'maintenance_team_id' => $otherTeam->id,
            'tool_code' => '99X',
        ])
        ->assertRedirect(route('employees.create'))
        ->assertSessionHasErrors('maintenance_team_id');

    expect(EmployeeProfile::query()->where('tool_code', '99X')->exists())->toBeFalse();
});

it('prevents managers from creating deliveries for maintainers from another team', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager);
    $otherEmployee = employeeProfileForManager($otherManager);
    $toolType = ToolType::factory()->create();

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validScopedToolDeliveryPayload($ownEmployee, $toolType))
        ->assertRedirect();

    $this
        ->actingAs($manager)
        ->post(route('tool-deliveries.store'), validScopedToolDeliveryPayload($otherEmployee, $toolType))
        ->assertInvalid(['employee_profile_id']);
});

it('prevents managers from approving or rejecting requests from another team', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager);
    $otherEmployee = employeeProfileForManager($otherManager);
    $ownRequest = ToolRequest::factory()->pending()->create(['employee_profile_id' => $ownEmployee->id]);
    $otherRequest = ToolRequest::factory()->pending()->create(['employee_profile_id' => $otherEmployee->id]);

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.approve', $ownRequest))
        ->assertRedirect(route('tool-requests.show', $ownRequest));

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.approve', $otherRequest))
        ->assertForbidden();

    $this
        ->actingAs($manager)
        ->patch(route('tool-requests.reject', $otherRequest), [
            'review_notes' => 'Fora da minha equipe.',
        ])
        ->assertForbidden();
});

it('prevents managers from resolving incidents from another team', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager);
    $otherEmployee = employeeProfileForManager($otherManager);
    $ownIncident = ToolIncident::factory()->inReview()->create(['employee_profile_id' => $ownEmployee->id]);
    $otherIncident = ToolIncident::factory()->inReview()->create(['employee_profile_id' => $otherEmployee->id]);

    $this
        ->actingAs($manager)
        ->patch(route('tool-incidents.resolve', $ownIncident), [
            'resolution_notes' => 'Resolvido dentro da equipe.',
        ])
        ->assertRedirect(route('tool-incidents.show', $ownIncident));

    $this
        ->actingAs($manager)
        ->patch(route('tool-incidents.resolve', $otherIncident), [
            'resolution_notes' => 'Tentativa fora da equipe.',
        ])
        ->assertForbidden();
});

it('prevents managers from generating pdfs for lists from another team', function (): void {
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager);
    $otherEmployee = employeeProfileForManager($otherManager);
    $ownList = EmployeeToolList::factory()->create(['employee_profile_id' => $ownEmployee->id]);
    $otherList = EmployeeToolList::factory()->create(['employee_profile_id' => $otherEmployee->id]);

    $this
        ->actingAs($manager)
        ->get(route('employee-tool-lists.pdf', $ownList))
        ->assertOk();

    $this
        ->actingAs($manager)
        ->get(route('employee-tool-lists.pdf', $otherList))
        ->assertForbidden();
});

it('scopes the manager dashboard to the manager team only', function (): void {
    Carbon::setTestNow('2026-07-06 10:00:00');

    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $ownEmployee = employeeProfileForManager($manager);
    $otherEmployee = employeeProfileForManager($otherManager);

    EmployeeToolList::factory()->create([
        'employee_profile_id' => $ownEmployee->id,
        'status' => EmployeeToolListStatus::Outdated->value,
        'review_due_at' => '2026-07-05',
    ]);
    EmployeeToolList::factory()->create([
        'employee_profile_id' => $otherEmployee->id,
        'status' => EmployeeToolListStatus::Outdated->value,
        'review_due_at' => '2026-07-05',
    ]);

    ToolRequest::factory()->pending()->create(['employee_profile_id' => $ownEmployee->id]);
    ToolRequest::factory()->pending()->create(['employee_profile_id' => $otherEmployee->id]);
    ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $ownEmployee->id]);
    ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $otherEmployee->id]);
    ToolIncident::factory()->open()->create(['employee_profile_id' => $ownEmployee->id]);
    ToolIncident::factory()->open()->create(['employee_profile_id' => $otherEmployee->id]);

    $this
        ->actingAs($manager)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('dashboard.mode', 'manager')
            ->where('dashboard.scope', 'team')
            ->where('dashboard.indicators.active_maintainers', 1)
            ->where('dashboard.indicators.tool_lists_outdated', 1)
            ->where('dashboard.indicators.pending_tool_requests', 1)
            ->where('dashboard.indicators.deliveries_pending_confirmation', 1)
            ->where('dashboard.indicators.open_tool_incidents', 1)
            ->where('dashboard.indicators.overdue_tool_lists', 1));
});

it('keeps pcm able to view all operational records without managing critical actions', function (): void {
    $pcm = User::factory()->pcm()->create();
    $manager = User::factory()->manager()->create();
    $otherManager = User::factory()->manager()->create();
    $firstEmployee = employeeProfileForManager($manager, ['tool_code' => '18D']);
    $secondEmployee = employeeProfileForManager($otherManager, ['tool_code' => '22A']);
    $request = ToolRequest::factory()->pending()->create(['employee_profile_id' => $firstEmployee->id]);
    $delivery = ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $firstEmployee->id]);
    $incident = ToolIncident::factory()->open()->create(['employee_profile_id' => $secondEmployee->id]);

    $this
        ->actingAs($pcm)
        ->get(route('employees.index'))
        ->assertOk()
        ->assertSee('18D')
        ->assertSee('22A');

    $this
        ->actingAs($pcm)
        ->patch(route('tool-requests.approve', $request))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-deliveries.cancel', $delivery))
        ->assertForbidden();

    $this
        ->actingAs($pcm)
        ->patch(route('tool-incidents.resolve', $incident), [
            'resolution_notes' => 'PCM acompanha, mas nao resolve.',
        ])
        ->assertForbidden();
});
