<?php

use App\Enums\EmployeeToolListStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\ToolDelivery;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\User;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->withoutVite();
});

function activeEmployeeWithList(string $status, ?string $reviewDueAt = null): EmployeeProfile
{
    $employee = EmployeeProfile::factory()->create();

    EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'status' => $status,
        'review_due_at' => $reviewDueAt,
        'active' => true,
    ]);

    return $employee;
}

it('allows admins managers and pcm users to view full operational indicators', function (): void {
    Carbon::setTestNow('2026-07-06 10:00:00');

    $withoutList = EmployeeProfile::factory()->create();
    $inactiveListOnly = EmployeeProfile::factory()->create();
    EmployeeToolList::factory()->inactive()->create([
        'employee_profile_id' => $inactiveListOnly->id,
    ]);

    $pendingListEmployee = activeEmployeeWithList(EmployeeToolListStatus::PendingInitialSetup->value);
    activeEmployeeWithList(EmployeeToolListStatus::Outdated->value);
    activeEmployeeWithList(EmployeeToolListStatus::UnderReview->value);
    activeEmployeeWithList(EmployeeToolListStatus::Updated->value, '2026-07-05');
    activeEmployeeWithList(EmployeeToolListStatus::Updated->value, '2026-07-06');
    activeEmployeeWithList(EmployeeToolListStatus::Updated->value, '2026-07-13');
    activeEmployeeWithList(EmployeeToolListStatus::Updated->value, '2026-07-14');
    EmployeeProfile::factory()->inactive()->create();

    ToolRequest::factory()->pending()->count(2)->create([
        'employee_profile_id' => $pendingListEmployee->id,
    ]);
    ToolRequest::factory()->approved()->create([
        'employee_profile_id' => $pendingListEmployee->id,
    ]);

    ToolDelivery::factory()->pendingConfirmation()->count(2)->create([
        'employee_profile_id' => $withoutList->id,
    ]);
    ToolDelivery::factory()->refused()->create([
        'employee_profile_id' => $withoutList->id,
    ]);
    ToolDelivery::factory()->confirmed()->create([
        'employee_profile_id' => $withoutList->id,
    ]);

    ToolIncident::factory()->open()->count(2)->create([
        'employee_profile_id' => $inactiveListOnly->id,
    ]);
    ToolIncident::factory()->inReview()->create([
        'employee_profile_id' => $inactiveListOnly->id,
    ]);
    ToolIncident::factory()->resolved()->create([
        'employee_profile_id' => $inactiveListOnly->id,
    ]);

    $users = [
        User::factory()->admin()->create(),
        User::factory()->manager()->create(),
        User::factory()->pcm()->create(),
    ];

    foreach ($users as $user) {
        $this
            ->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('dashboard.mode', 'manager')
                ->where('dashboard.indicators.active_maintainers', 9)
                ->where('dashboard.indicators.maintainers_without_active_tool_list', 2)
                ->where('dashboard.indicators.tool_lists_pending_initial_setup', 1)
                ->where('dashboard.indicators.tool_lists_outdated', 1)
                ->where('dashboard.indicators.tool_lists_under_review', 1)
                ->where('dashboard.indicators.pending_tool_requests', 2)
                ->where('dashboard.indicators.deliveries_pending_confirmation', 2)
                ->where('dashboard.indicators.refused_deliveries', 1)
                ->where('dashboard.indicators.open_tool_incidents', 2)
                ->where('dashboard.indicators.tool_incidents_in_review', 1)
                ->where('dashboard.indicators.overdue_tool_lists', 1)
                ->where('dashboard.indicators.tool_lists_due_soon', 2));
    }
});

it('shows maintainers only their own operational summary', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $otherEmployee = EmployeeProfile::factory()->create([
        'tool_code' => '22A',
    ]);

    EmployeeToolList::factory()->create([
        'employee_profile_id' => $employee->id,
        'status' => EmployeeToolListStatus::Outdated->value,
    ]);
    EmployeeToolList::factory()->create([
        'employee_profile_id' => $otherEmployee->id,
        'status' => EmployeeToolListStatus::Updated->value,
    ]);

    ToolRequest::factory()->pending()->create(['employee_profile_id' => $employee->id]);
    ToolRequest::factory()->pending()->create(['employee_profile_id' => $otherEmployee->id]);
    ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);
    ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $otherEmployee->id]);
    ToolIncident::factory()->open()->create(['employee_profile_id' => $employee->id]);
    ToolIncident::factory()->open()->create(['employee_profile_id' => $otherEmployee->id]);

    $this
        ->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('22A')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('dashboard.mode', 'maintainer')
            ->where('dashboard.employee.tool_code', '18D')
            ->where('dashboard.own.tool_list_status', EmployeeToolListStatus::Outdated->value)
            ->where('dashboard.own.pending_tool_requests', 1)
            ->where('dashboard.own.deliveries_pending_confirmation', 1)
            ->where('dashboard.own.open_tool_incidents', 1)
            ->missing('dashboard.indicators'));
});

it('does not alter operational data when the dashboard is viewed', function (): void {
    $employee = activeEmployeeWithList(EmployeeToolListStatus::Outdated->value, '2026-07-01');
    $list = $employee->activeToolList()->firstOrFail();
    ToolRequest::factory()->pending()->create(['employee_profile_id' => $employee->id]);
    ToolDelivery::factory()->pendingConfirmation()->create(['employee_profile_id' => $employee->id]);
    ToolIncident::factory()->open()->create(['employee_profile_id' => $employee->id]);

    $counts = [
        'employees' => EmployeeProfile::query()->count(),
        'lists' => EmployeeToolList::query()->count(),
        'requests' => ToolRequest::query()->count(),
        'deliveries' => ToolDelivery::query()->count(),
        'incidents' => ToolIncident::query()->count(),
    ];

    $this
        ->actingAs(User::factory()->manager()->create())
        ->get(route('dashboard'))
        ->assertOk();

    expect(EmployeeProfile::query()->count())->toBe($counts['employees'])
        ->and(EmployeeToolList::query()->count())->toBe($counts['lists'])
        ->and(ToolRequest::query()->count())->toBe($counts['requests'])
        ->and(ToolDelivery::query()->count())->toBe($counts['deliveries'])
        ->and(ToolIncident::query()->count())->toBe($counts['incidents'])
        ->and($list->refresh())
        ->status->toBe(EmployeeToolListStatus::Outdated->value)
        ->review_due_at->toDateString()->toBe('2026-07-01');
});
