<?php

namespace App\Http\Controllers;

use App\Application\Employees\CreateEmployeeProfileAction;
use App\Application\Employees\DeactivateEmployeeProfileAction;
use App\Application\Employees\UpdateEmployeeProfileAction;
use App\Enums\UserRole;
use App\Http\Requests\StoreEmployeeProfileRequest;
use App\Http\Requests\UpdateEmployeeProfileRequest;
use App\Models\EmployeeProfile;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeProfileController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', EmployeeProfile::class);

        return Inertia::render('Employees/Index', [
            'employees' => EmployeeProfile::query()
                ->with(['user', 'position'])
                ->join('users', 'employee_profiles.user_id', '=', 'users.id')
                ->orderBy('users.name')
                ->select('employee_profiles.*')
                ->get()
                ->map(fn (EmployeeProfile $employee): array => $this->serializeEmployee($employee)),
            'can' => [
                'manage' => Gate::allows('create', EmployeeProfile::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', EmployeeProfile::class);

        return Inertia::render('Employees/Create', [
            'positions' => $this->activePositionOptions(),
            'users' => $this->availableMaintainerUserOptions(),
        ]);
    }

    public function store(StoreEmployeeProfileRequest $request, CreateEmployeeProfileAction $action): RedirectResponse
    {
        Gate::authorize('create', EmployeeProfile::class);

        $action->execute($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Manutentor cadastrado com sucesso.');
    }

    public function show(EmployeeProfile $employee): Response
    {
        Gate::authorize('view', $employee);

        return Inertia::render('Employees/Show', [
            'employee' => $this->serializeEmployee($employee->load(['user', 'position'])),
            'can' => [
                'manage' => Gate::allows('update', $employee),
                'viewAny' => Gate::allows('viewAny', EmployeeProfile::class),
            ],
        ]);
    }

    public function edit(EmployeeProfile $employee): Response
    {
        Gate::authorize('update', $employee);

        return Inertia::render('Employees/Edit', [
            'employee' => $this->serializeEmployee($employee->load(['user', 'position'])),
            'positions' => $this->activePositionOptions(),
        ]);
    }

    public function update(
        UpdateEmployeeProfileRequest $request,
        EmployeeProfile $employee,
        UpdateEmployeeProfileAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $employee);

        $action->execute($employee, $request->validated());

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Manutentor atualizado com sucesso.');
    }

    public function deactivate(EmployeeProfile $employee, DeactivateEmployeeProfileAction $action): RedirectResponse
    {
        Gate::authorize('deactivate', $employee);

        $action->execute($employee);

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Manutentor inativado com sucesso.');
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    private function activePositionOptions(): array
    {
        return Position::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Position $position): array => [
                'id' => $position->id,
                'name' => $position->name,
            ])
            ->all();
    }

    /**
     * @return array<int, array{id: int, name: string, email: string}>
     */
    private function availableMaintainerUserOptions(): array
    {
        return User::query()
            ->where('role', UserRole::Maintainer->value)
            ->whereDoesntHave('employeeProfile')
            ->orderBy('name')
            ->get(['id', 'name', 'email'])
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ])
            ->all();
    }

    /**
     * @return array{
     *     id: int,
     *     tool_code: string,
     *     active: bool,
     *     notes: string|null,
     *     user: array{id: int, name: string, email: string},
     *     position: array{id: int, name: string}
     * }
     */
    private function serializeEmployee(EmployeeProfile $employee): array
    {
        return [
            'id' => $employee->id,
            'tool_code' => $employee->tool_code,
            'active' => $employee->active,
            'notes' => $employee->notes,
            'user' => [
                'id' => $employee->user->id,
                'name' => $employee->user->name,
                'email' => $employee->user->email,
            ],
            'position' => [
                'id' => $employee->position->id,
                'name' => $employee->position->name,
            ],
        ];
    }
}
