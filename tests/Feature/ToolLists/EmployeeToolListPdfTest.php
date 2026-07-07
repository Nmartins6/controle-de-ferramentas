<?php

use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolDelivery;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function (): void {
    $this->withoutVite();
});

function employeeToolListWithItem(array $employeeOverrides = []): EmployeeToolList
{
    $employee = EmployeeProfile::factory()->create(array_replace([
        'tool_code' => '18D',
    ], $employeeOverrides));

    $list = EmployeeToolList::factory()->updated()->create([
        'employee_profile_id' => $employee->id,
        'review_due_at' => '2026-08-10',
        'notes' => 'Lista conferida no almoxarifado.',
    ]);

    EmployeeToolListItem::factory()->create([
        'employee_tool_list_id' => $list->id,
        'tool_type_id' => ToolType::factory()->create([
            'name' => 'Multimetro digital',
            'unit' => 'un',
        ])->id,
        'quantity' => 1,
        'condition' => 'good',
        'notes' => 'Com pontas de prova.',
    ]);

    return $list;
}

it('allows admins pcm and owning managers to generate pdf for employee tool lists', function (): void {
    $manager = User::factory()->manager()->create();
    $team = maintenanceTeamForManager($manager);
    $list = employeeToolListWithItem(['maintenance_team_id' => $team->id]);

    $users = [
        User::factory()->admin()->create(),
        $manager,
        User::factory()->pcm()->create(),
    ];

    foreach ($users as $user) {
        $this
            ->actingAs($user)
            ->get(route('employee-tool-lists.pdf', $list))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
});

it('allows maintainers to generate pdf only for their own list', function (): void {
    $user = User::factory()->maintainer()->create();
    $employee = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'tool_code' => '18D',
    ]);
    $ownList = EmployeeToolList::factory()->updated()->create([
        'employee_profile_id' => $employee->id,
    ]);
    $otherList = employeeToolListWithItem(['tool_code' => '22A']);

    $this
        ->actingAs($user)
        ->get(route('employee-tool-lists.pdf', $ownList))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this
        ->actingAs($user)
        ->get(route('employee-tool-lists.pdf', $otherList))
        ->assertForbidden();
});

it('returns not found when trying to generate pdf for a missing list', function (): void {
    $this
        ->actingAs(User::factory()->manager()->create())
        ->get('/employee-tool-lists/999999/pdf')
        ->assertNotFound();
});

it('does not alter lists items requests deliveries or incidents when generating the pdf', function (): void {
    Carbon::setTestNow('2026-07-06 09:30:00');

    $manager = User::factory()->manager()->create();
    $team = maintenanceTeamForManager($manager);
    $list = employeeToolListWithItem(['maintenance_team_id' => $team->id]);
    $item = $list->items()->firstOrFail();
    $requestsCount = ToolRequest::query()->count();
    $deliveriesCount = ToolDelivery::query()->count();
    $incidentsCount = ToolIncident::query()->count();

    $this
        ->actingAs($manager)
        ->get(route('employee-tool-lists.pdf', $list))
        ->assertOk();

    expect($list->refresh())
        ->status->toBe('updated')
        ->review_due_at->toDateString()->toBe('2026-08-10')
        ->notes->toBe('Lista conferida no almoxarifado.')
        ->and($item->refresh())
        ->quantity->toBe('1.00')
        ->condition->toBe('good')
        ->notes->toBe('Com pontas de prova.')
        ->and(ToolRequest::query()->count())->toBe($requestsCount)
        ->and(ToolDelivery::query()->count())->toBe($deliveriesCount)
        ->and(ToolIncident::query()->count())->toBe($incidentsCount);
});

it('renders the employee profile tool code in the pdf template', function (): void {
    Carbon::setTestNow('2026-07-06 09:30:00');

    $list = employeeToolListWithItem()->load([
        'employeeProfile.user',
        'employeeProfile.position',
        'items.toolType.category',
    ]);

    $html = view('pdf.employee-tool-list', [
        'list' => $list,
        'issuedAt' => now(),
    ])->render();

    expect($html)
        ->toContain('18D')
        ->toContain('Codigo das ferramentas do manutentor')
        ->toContain('Multimetro digital')
        ->toContain('Assinatura do manutentor')
        ->toContain('Assinatura do gestor')
        ->and($list->items->first()->getAttributes())->not->toHaveKey('tool_code');
});
