<?php

namespace App\Http\Controllers;

use App\Application\ToolLists\AddEmployeeToolListItemAction;
use App\Application\ToolLists\ApplyStandardToolKitToEmployeeAction;
use App\Application\ToolLists\CreateEmployeeToolListAction;
use App\Application\ToolLists\MarkEmployeeToolListOutdatedAction;
use App\Application\ToolLists\MarkEmployeeToolListUpdatedAction;
use App\Application\ToolLists\RemoveEmployeeToolListItemAction;
use App\Application\ToolLists\UpdateEmployeeToolListAction;
use App\Application\ToolLists\UpdateEmployeeToolListItemAction;
use App\Enums\EmployeeToolListItemCondition;
use App\Enums\EmployeeToolListStatus;
use App\Http\Requests\MarkEmployeeToolListOutdatedRequest;
use App\Http\Requests\ApplyStandardToolKitRequest;
use App\Http\Requests\StoreEmployeeToolListItemRequest;
use App\Http\Requests\StoreEmployeeToolListRequest;
use App\Http\Requests\UpdateEmployeeToolListItemRequest;
use App\Http\Requests\UpdateEmployeeToolListRequest;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\ToolType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeToolListController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', EmployeeToolList::class);

        $query = EmployeeToolList::query()
            ->with(['employeeProfile.user', 'employeeProfile.position'])
            ->withCount('items')
            ->join('employee_profiles', 'employee_tool_lists.employee_profile_id', '=', 'employee_profiles.id')
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->select('employee_tool_lists.*');

        $this->scopeEmployeeVisibility($query, $request);

        return Inertia::render('ToolLists/EmployeeLists/Index', [
            'lists' => $query
                ->get()
                ->map(fn (EmployeeToolList $list): array => $this->serializeList($list)),
            'can' => [
                'manage' => Gate::allows('create', EmployeeToolList::class),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', EmployeeToolList::class);

        return Inertia::render('ToolLists/EmployeeLists/Create', [
            'employees' => $this->availableEmployeeOptions($request),
            'employeesForStandardKit' => $this->activeEmployeeOptions($request),
        ]);
    }

    public function store(StoreEmployeeToolListRequest $request, CreateEmployeeToolListAction $action): RedirectResponse
    {
        Gate::authorize('create', EmployeeToolList::class);

        $action->execute($request->validated());

        return redirect()
            ->route('employee-tool-lists.index')
            ->with('success', 'Lista individual criada com sucesso.');
    }

    public function applyStandard(
        ApplyStandardToolKitRequest $request,
        ApplyStandardToolKitToEmployeeAction $action,
    ): RedirectResponse {
        Gate::authorize('create', EmployeeToolList::class);

        $employee = EmployeeProfile::query()->findOrFail($request->validated('employee_profile_id'));
        $list = $action->execute($employee);

        return redirect()
            ->route('employee-tool-lists.show', $list)
            ->with('success', 'Lista padrao aplicada com sucesso.');
    }

    public function show(EmployeeToolList $employeeToolList): Response
    {
        Gate::authorize('view', $employeeToolList);

        return Inertia::render('ToolLists/EmployeeLists/Show', [
            'list' => $this->serializeList(
                $employeeToolList->load([
                    'employeeProfile.user',
                    'employeeProfile.position',
                    'items.toolType.category',
                ])->loadCount('items'),
                includeItems: true,
            ),
            'toolTypes' => $this->activeToolTypeOptions(),
            'conditions' => EmployeeToolListItemCondition::values(),
            'can' => [
                'manage' => Gate::allows('update', $employeeToolList),
                'generatePdf' => Gate::allows('generatePdf', $employeeToolList),
            ],
        ]);
    }

    public function edit(EmployeeToolList $employeeToolList): Response
    {
        Gate::authorize('update', $employeeToolList);

        return Inertia::render('ToolLists/EmployeeLists/Edit', [
            'list' => $this->serializeList($employeeToolList->load(['employeeProfile.user', 'employeeProfile.position'])->loadCount('items')),
            'statuses' => EmployeeToolListStatus::values(),
        ]);
    }

    public function update(
        UpdateEmployeeToolListRequest $request,
        EmployeeToolList $employeeToolList,
        UpdateEmployeeToolListAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $employeeToolList);

        $action->execute($employeeToolList, $request->validated());

        return redirect()
            ->route('employee-tool-lists.show', $employeeToolList)
            ->with('success', 'Lista individual atualizada com sucesso.');
    }

    public function markUpdated(
        EmployeeToolList $employeeToolList,
        MarkEmployeeToolListUpdatedAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $employeeToolList);

        $action->execute($employeeToolList);

        return redirect()
            ->route('employee-tool-lists.show', $employeeToolList)
            ->with('success', 'Lista marcada como atualizada.');
    }

    public function markOutdated(
        MarkEmployeeToolListOutdatedRequest $request,
        EmployeeToolList $employeeToolList,
        MarkEmployeeToolListOutdatedAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $employeeToolList);

        $action->execute($employeeToolList, $request->validated());

        return redirect()
            ->route('employee-tool-lists.show', $employeeToolList)
            ->with('success', 'Lista marcada como desatualizada.');
    }

    public function storeItem(
        StoreEmployeeToolListItemRequest $request,
        EmployeeToolList $employeeToolList,
        AddEmployeeToolListItemAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $employeeToolList);

        $action->execute($employeeToolList, $request->validated());

        return redirect()
            ->route('employee-tool-lists.show', $employeeToolList)
            ->with('success', 'Item adicionado com sucesso.');
    }

    public function updateItem(
        UpdateEmployeeToolListItemRequest $request,
        EmployeeToolList $employeeToolList,
        EmployeeToolListItem $item,
        UpdateEmployeeToolListItemAction $action,
    ): RedirectResponse {
        $this->ensureItemBelongsToList($employeeToolList, $item);
        Gate::authorize('update', $employeeToolList);

        $action->execute($item, $request->validated());

        return redirect()
            ->route('employee-tool-lists.show', $employeeToolList)
            ->with('success', 'Item atualizado com sucesso.');
    }

    public function destroyItem(
        EmployeeToolList $employeeToolList,
        EmployeeToolListItem $item,
        RemoveEmployeeToolListItemAction $action,
    ): RedirectResponse {
        $this->ensureItemBelongsToList($employeeToolList, $item);
        Gate::authorize('update', $employeeToolList);

        $action->execute($item);

        return redirect()
            ->route('employee-tool-lists.show', $employeeToolList)
            ->with('success', 'Item removido com sucesso.');
    }

    private function ensureItemBelongsToList(EmployeeToolList $list, EmployeeToolListItem $item): void
    {
        abort_unless($item->employee_tool_list_id === $list->id, 404);
    }

    private function scopeEmployeeVisibility($query, Request $request): void
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->isPcm()) {
            return;
        }

        if ($user->isManager()) {
            $query->whereIn('employee_profiles.maintenance_team_id', $user->managedMaintenanceTeams()->select('id'));

            return;
        }

        $query->where('employee_profiles.user_id', $user->id);
    }

    /**
     * @return array<int, array{id: int, name: string, tool_code: string, position: string}>
     */
    private function availableEmployeeOptions(Request $request): array
    {
        return EmployeeProfile::query()
            ->active()
            ->visibleTo($request->user())
            ->with(['user', 'position'])
            ->whereDoesntHave('toolLists', fn ($query) => $query->active())
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->select('employee_profiles.*')
            ->get()
            ->map(fn (EmployeeProfile $employee): array => [
                'id' => $employee->id,
                'name' => $employee->user->name,
                'tool_code' => $employee->tool_code,
                'position' => $employee->position->name,
            ])
            ->all();
    }

    /**
     * @return array<int, array{id: int, name: string, tool_code: string, position: string}>
     */
    private function activeEmployeeOptions(Request $request): array
    {
        return EmployeeProfile::query()
            ->active()
            ->visibleTo($request->user())
            ->with(['user', 'position'])
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->select('employee_profiles.*')
            ->get()
            ->map(fn (EmployeeProfile $employee): array => [
                'id' => $employee->id,
                'name' => $employee->user->name,
                'tool_code' => $employee->tool_code,
                'position' => $employee->position->name,
            ])
            ->all();
    }

    /**
     * @return array<int, array{id: int, name: string, category: string}>
     */
    private function activeToolTypeOptions(): array
    {
        return ToolType::query()
            ->active()
            ->with('category')
            ->join('tool_categories', 'tool_types.tool_category_id', '=', 'tool_categories.id')
            ->orderBy('tool_categories.name')
            ->orderBy('tool_types.name')
            ->select('tool_types.*')
            ->get()
            ->map(fn (ToolType $toolType): array => [
                'id' => $toolType->id,
                'name' => $toolType->name,
                'category' => $toolType->category->name,
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeList(EmployeeToolList $list, bool $includeItems = false): array
    {
        $data = [
            'id' => $list->id,
            'status' => $list->status,
            'active' => $list->active,
            'last_reviewed_at' => $list->last_reviewed_at?->toDateTimeString(),
            'review_due_at' => $list->review_due_at?->toDateString(),
            'notes' => $list->notes,
            'items_count' => $list->items_count ?? $list->items()->count(),
            'employee' => [
                'id' => $list->employeeProfile->id,
                'name' => $list->employeeProfile->user->name,
                'email' => $list->employeeProfile->user->email,
                'tool_code' => $list->employeeProfile->tool_code,
                'active' => $list->employeeProfile->active,
                'position' => [
                    'id' => $list->employeeProfile->position->id,
                    'name' => $list->employeeProfile->position->name,
                ],
            ],
        ];

        if ($includeItems) {
            $data['items'] = $list->items
                ->sortBy(fn (EmployeeToolListItem $item): string => $item->toolType->name)
                ->values()
                ->map(fn (EmployeeToolListItem $item): array => [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'condition' => $item->condition,
                    'notes' => $item->notes,
                    'tool_type' => [
                        'id' => $item->toolType->id,
                        'name' => $item->toolType->name,
                        'unit' => $item->toolType->unit,
                        'active' => $item->toolType->active,
                        'category' => [
                            'id' => $item->toolType->category->id,
                            'name' => $item->toolType->category->name,
                        ],
                    ],
                ])
                ->all();
        }

        return $data;
    }
}
