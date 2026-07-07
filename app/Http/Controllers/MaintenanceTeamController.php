<?php

namespace App\Http\Controllers;

use App\Application\MaintenanceTeams\CreateMaintenanceTeamAction;
use App\Application\MaintenanceTeams\DeactivateMaintenanceTeamAction;
use App\Application\MaintenanceTeams\UpdateMaintenanceTeamAction;
use App\Enums\UserRole;
use App\Http\Requests\StoreMaintenanceTeamRequest;
use App\Http\Requests\UpdateMaintenanceTeamRequest;
use App\Models\MaintenanceTeam;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MaintenanceTeamController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', MaintenanceTeam::class);

        return Inertia::render('MaintenanceTeams/Index', [
            'teams' => MaintenanceTeam::query()
                ->visibleTo($request->user())
                ->with(['manager', 'employees'])
                ->withCount('employees')
                ->orderBy('name')
                ->get()
                ->map(fn (MaintenanceTeam $team): array => $this->serializeTeam($team))
                ->all(),
            'can' => [
                'manage' => Gate::allows('create', MaintenanceTeam::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', MaintenanceTeam::class);

        return Inertia::render('MaintenanceTeams/Create', [
            'managers' => $this->managerOptions(),
        ]);
    }

    public function store(
        StoreMaintenanceTeamRequest $request,
        CreateMaintenanceTeamAction $action,
    ): RedirectResponse {
        Gate::authorize('create', MaintenanceTeam::class);

        $action->execute($request->validated());

        return redirect()
            ->route('maintenance-teams.index')
            ->with('success', 'Equipe de manutenção criada com sucesso.');
    }

    public function show(MaintenanceTeam $maintenanceTeam): Response
    {
        Gate::authorize('view', $maintenanceTeam);

        return Inertia::render('MaintenanceTeams/Show', [
            'team' => $this->serializeTeam(
                $maintenanceTeam->load(['manager', 'employees.user', 'employees.position'])->loadCount('employees'),
                includeEmployees: true,
            ),
            'can' => [
                'manage' => Gate::allows('update', $maintenanceTeam),
            ],
        ]);
    }

    public function edit(MaintenanceTeam $maintenanceTeam): Response
    {
        Gate::authorize('update', $maintenanceTeam);

        return Inertia::render('MaintenanceTeams/Edit', [
            'team' => $this->serializeTeam($maintenanceTeam->load('manager')->loadCount('employees')),
            'managers' => $this->managerOptions(),
            'can' => [
                'deactivate' => Gate::allows('deactivate', $maintenanceTeam),
            ],
        ]);
    }

    public function update(
        UpdateMaintenanceTeamRequest $request,
        MaintenanceTeam $maintenanceTeam,
        UpdateMaintenanceTeamAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $maintenanceTeam);

        $action->execute($maintenanceTeam, $request->validated());

        return redirect()
            ->route('maintenance-teams.show', $maintenanceTeam)
            ->with('success', 'Equipe de manutenção atualizada com sucesso.');
    }

    public function deactivate(
        MaintenanceTeam $maintenanceTeam,
        DeactivateMaintenanceTeamAction $action,
    ): RedirectResponse {
        Gate::authorize('deactivate', $maintenanceTeam);

        $action->execute($maintenanceTeam);

        return redirect()
            ->route('maintenance-teams.show', $maintenanceTeam)
            ->with('success', 'Equipe de manutenção inativada com sucesso.');
    }

    /**
     * @return list<array{id: int, name: string, email: string}>
     */
    private function managerOptions(): array
    {
        return User::query()
            ->active()
            ->where('role', UserRole::Manager->value)
            ->orderBy('name')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeTeam(MaintenanceTeam $team, bool $includeEmployees = false): array
    {
        $data = [
            'id' => $team->id,
            'name' => $team->name,
            'active' => $team->active,
            'notes' => $team->notes,
            'employees_count' => $team->employees_count ?? $team->employees()->count(),
            'manager' => [
                'id' => $team->manager->id,
                'name' => $team->manager->name,
                'email' => $team->manager->email,
            ],
        ];

        if ($includeEmployees) {
            $data['employees'] = $team->employees
                ->sortBy(fn ($employee): string => $employee->user->name)
                ->values()
                ->map(fn ($employee): array => [
                    'id' => $employee->id,
                    'name' => $employee->user->name,
                    'email' => $employee->user->email,
                    'tool_code' => $employee->tool_code,
                    'active' => $employee->active,
                    'position' => [
                        'id' => $employee->position->id,
                        'name' => $employee->position->name,
                    ],
                ])
                ->all();
        }

        return $data;
    }
}
