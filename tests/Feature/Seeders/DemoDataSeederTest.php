<?php

use App\Enums\EmployeeToolListStatus;
use App\Enums\ToolDeliveryStatus;
use App\Enums\ToolIncidentStatus;
use App\Enums\ToolRequestStatus;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\MaintenanceTeam;
use App\Models\StandardToolKit;
use App\Models\ToolCategory;
use App\Models\ToolDelivery;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\ToolType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

it('seeds realistic demo data idempotently', function (): void {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $manager = User::query()->where('email', 'manager@example.com')->firstOrFail();
    $managerTurnoB = User::query()->where('email', 'manager.turnob@example.com')->firstOrFail();
    $pcm = User::query()->where('email', 'pcm@example.com')->firstOrFail();
    $nicolas = User::query()->where('email', 'nicolas@example.com')->firstOrFail();

    expect(User::query()->count())->toBe(7)
        ->and(Hash::check('password', $admin->password))->toBeTrue()
        ->and(Hash::check('password', $manager->password))->toBeTrue()
        ->and(Hash::check('password', $managerTurnoB->password))->toBeTrue()
        ->and(Hash::check('password', $pcm->password))->toBeTrue()
        ->and(Hash::check('password', $nicolas->password))->toBeTrue();

    expect(MaintenanceTeam::query()->count())->toBe(2)
        ->and(MaintenanceTeam::query()->where('manager_user_id', $manager->id)->exists())->toBeTrue()
        ->and(MaintenanceTeam::query()->where('manager_user_id', $managerTurnoB->id)->exists())->toBeTrue();

    $nicolasProfile = EmployeeProfile::query()
        ->where('tool_code', '18D')
        ->with('activeToolList.items')
        ->firstOrFail();

    expect(EmployeeProfile::query()->pluck('tool_code')->all())->toContain('18D', '22A', '15C')
        ->and($nicolasProfile->maintenanceTeam->name)->toBe('Equipe Manutenção Geral')
        ->and($nicolasProfile->activeToolList)->not->toBeNull()
        ->and($nicolasProfile->activeToolList->items)->toHaveCount(4)
        ->and($nicolasProfile->activeToolList->items->first()->getAttributes())->not->toHaveKey('tool_code');

    expect(ToolCategory::query()->count())->toBe(6)
        ->and(ToolType::query()->count())->toBe(10)
        ->and(StandardToolKit::query()->where('active', true)->where('is_primary', true)->count())->toBe(3);

    expect(ToolRequest::query()->where('status', ToolRequestStatus::Pending->value)->count())->toBe(1)
        ->and(ToolDelivery::query()->where('status', ToolDeliveryStatus::PendingConfirmation->value)->count())->toBe(1)
        ->and(ToolIncident::query()->where('status', ToolIncidentStatus::Open->value)->count())->toBe(1);

    expect(EmployeeToolList::query()->where('status', EmployeeToolListStatus::Outdated->value)->count())->toBe(1)
        ->and(EmployeeToolList::query()->whereDate('review_due_at', '<', Carbon::today())->count())->toBe(1)
        ->and(EmployeeToolList::query()
            ->whereDate('review_due_at', '>=', Carbon::today())
            ->whereDate('review_due_at', '<=', Carbon::today()->addDays(7))
            ->count())->toBe(1);

    $this
        ->actingAs($admin)
        ->get(route('employee-tool-lists.pdf', $nicolasProfile->activeToolList))
        ->assertOk();
});
