<?php

namespace App\Http\Controllers;

use App\Application\Incidents\CancelToolIncidentAction;
use App\Application\Incidents\CreateToolIncidentAction;
use App\Application\Incidents\MarkToolIncidentInReviewAction;
use App\Application\Incidents\ResolveToolIncidentAction;
use App\Enums\Permission;
use App\Enums\ToolIncidentType;
use App\Http\Requests\CancelToolIncidentRequest;
use App\Http\Requests\MarkToolIncidentInReviewRequest;
use App\Http\Requests\ResolveToolIncidentRequest;
use App\Http\Requests\StoreToolIncidentRequest;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolListItem;
use App\Models\ToolIncident;
use App\Models\ToolType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ToolIncidentController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', ToolIncident::class);

        $query = ToolIncident::query()
            ->with([
                'employeeProfile.user',
                'employeeProfile.position',
                'reportedBy',
                'resolvedBy',
                'toolType.category',
                'employeeToolListItem.toolType.category',
            ])
            ->join('employee_profiles', 'tool_incidents.employee_profile_id', '=', 'employee_profiles.id')
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderByDesc('tool_incidents.created_at')
            ->orderBy('users.name')
            ->select('tool_incidents.*');

        if (! $this->canViewAllIncidents($request)) {
            $query->where('employee_profiles.user_id', $request->user()->id);
        }

        return Inertia::render('Incidents/Index', [
            'incidents' => $query
                ->get()
                ->map(fn (ToolIncident $incident): array => $this->serializeIncident($incident))
                ->all(),
            'can' => [
                'create' => Gate::allows('create', ToolIncident::class),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', ToolIncident::class);

        return Inertia::render('Incidents/Create', [
            'employees' => $this->employeeOptions($request),
            'toolTypes' => $this->toolTypeOptions(),
            'listItems' => $this->listItemOptions($request),
            'types' => ToolIncidentType::values(),
        ]);
    }

    public function store(StoreToolIncidentRequest $request, CreateToolIncidentAction $action): RedirectResponse
    {
        Gate::authorize('create', ToolIncident::class);

        $incident = $action->execute($request->user(), $request->validated());

        return redirect()
            ->route('tool-incidents.show', $incident)
            ->with('success', 'Ocorrencia registrada com sucesso.');
    }

    public function show(ToolIncident $toolIncident): Response
    {
        Gate::authorize('view', $toolIncident);

        $toolIncident->load([
            'employeeProfile.user',
            'employeeProfile.position',
            'reportedBy',
            'resolvedBy',
            'toolType.category',
            'employeeToolListItem.toolType.category',
        ]);

        return Inertia::render('Incidents/Show', [
            'incident' => $this->serializeIncident($toolIncident),
            'can' => [
                'markInReview' => Gate::allows('markInReview', $toolIncident),
                'resolve' => Gate::allows('resolve', $toolIncident),
                'cancel' => Gate::allows('cancel', $toolIncident),
            ],
        ]);
    }

    public function markInReview(
        MarkToolIncidentInReviewRequest $request,
        ToolIncident $toolIncident,
        MarkToolIncidentInReviewAction $action,
    ): RedirectResponse {
        Gate::authorize('markInReview', $toolIncident);

        $action->execute($toolIncident);

        return redirect()
            ->route('tool-incidents.show', $toolIncident)
            ->with('success', 'Ocorrencia marcada em analise.');
    }

    public function resolve(
        ResolveToolIncidentRequest $request,
        ToolIncident $toolIncident,
        ResolveToolIncidentAction $action,
    ): RedirectResponse {
        Gate::authorize('resolve', $toolIncident);

        $action->execute($toolIncident, $request->user(), $request->validated());

        return redirect()
            ->route('tool-incidents.show', $toolIncident)
            ->with('success', 'Ocorrencia resolvida com sucesso.');
    }

    public function cancel(
        CancelToolIncidentRequest $request,
        ToolIncident $toolIncident,
        CancelToolIncidentAction $action,
    ): RedirectResponse {
        Gate::authorize('cancel', $toolIncident);

        $action->execute($toolIncident);

        return redirect()
            ->route('tool-incidents.show', $toolIncident)
            ->with('success', 'Ocorrencia cancelada com sucesso.');
    }

    private function canViewAllIncidents(Request $request): bool
    {
        return $request->user()->hasPermission(Permission::ViewIncidents)
            || $request->user()->hasPermission(Permission::ManageIncidents);
    }

    /**
     * @return array<int, array{id: int, name: string, tool_code: string, position: string}>
     */
    private function employeeOptions(Request $request): array
    {
        $query = EmployeeProfile::query()
            ->active()
            ->with(['user', 'position'])
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->select('employee_profiles.*');

        if (! $request->user()->hasPermission(Permission::ManageIncidents)) {
            $query->where('employee_profiles.user_id', $request->user()->id);
        }

        return $query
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
     * @return array<int, array{id: int, name: string, category: string, unit: string}>
     */
    private function toolTypeOptions(): array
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
                'unit' => $toolType->unit,
            ])
            ->all();
    }

    /**
     * @return array<int, array{id: int, employee_profile_id: int, tool_type_id: int, tool_type: string, category: string, quantity: string, condition: string}>
     */
    private function listItemOptions(Request $request): array
    {
        $query = EmployeeToolListItem::query()
            ->with([
                'toolType.category',
                'employeeToolList.employeeProfile.user',
            ])
            ->join('employee_tool_lists', 'employee_tool_list_items.employee_tool_list_id', '=', 'employee_tool_lists.id')
            ->join('employee_profiles', 'employee_tool_lists.employee_profile_id', '=', 'employee_profiles.id')
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->join('tool_types', 'employee_tool_list_items.tool_type_id', '=', 'tool_types.id')
            ->join('tool_categories', 'tool_types.tool_category_id', '=', 'tool_categories.id')
            ->orderBy('users.name')
            ->orderBy('tool_categories.name')
            ->orderBy('tool_types.name')
            ->select('employee_tool_list_items.*');

        if (! $request->user()->hasPermission(Permission::ManageIncidents)) {
            $query->where('employee_profiles.user_id', $request->user()->id);
        }

        return $query
            ->get()
            ->map(fn (EmployeeToolListItem $item): array => [
                'id' => $item->id,
                'employee_profile_id' => $item->employeeToolList->employee_profile_id,
                'tool_type_id' => $item->tool_type_id,
                'tool_type' => $item->toolType->name,
                'category' => $item->toolType->category->name,
                'quantity' => $item->quantity,
                'condition' => $item->condition,
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeIncident(ToolIncident $incident): array
    {
        return [
            'id' => $incident->id,
            'type' => $incident->type,
            'status' => $incident->status,
            'description' => $incident->description,
            'resolution_notes' => $incident->resolution_notes,
            'resolved_at' => $incident->resolved_at?->toDateTimeString(),
            'cancelled_at' => $incident->cancelled_at?->toDateTimeString(),
            'created_at' => $incident->created_at?->toDateTimeString(),
            'employee' => [
                'id' => $incident->employeeProfile->id,
                'name' => $incident->employeeProfile->user->name,
                'email' => $incident->employeeProfile->user->email,
                'tool_code' => $incident->employeeProfile->tool_code,
                'active' => $incident->employeeProfile->active,
                'position' => [
                    'id' => $incident->employeeProfile->position->id,
                    'name' => $incident->employeeProfile->position->name,
                ],
            ],
            'reported_by' => [
                'id' => $incident->reportedBy->id,
                'name' => $incident->reportedBy->name,
                'email' => $incident->reportedBy->email,
            ],
            'resolved_by' => $incident->resolvedBy ? [
                'id' => $incident->resolvedBy->id,
                'name' => $incident->resolvedBy->name,
                'email' => $incident->resolvedBy->email,
            ] : null,
            'tool_type' => $incident->toolType ? [
                'id' => $incident->toolType->id,
                'name' => $incident->toolType->name,
                'unit' => $incident->toolType->unit,
                'category' => [
                    'id' => $incident->toolType->category->id,
                    'name' => $incident->toolType->category->name,
                ],
            ] : null,
            'employee_tool_list_item' => $incident->employeeToolListItem ? [
                'id' => $incident->employeeToolListItem->id,
                'quantity' => $incident->employeeToolListItem->quantity,
                'condition' => $incident->employeeToolListItem->condition,
                'tool_type' => [
                    'id' => $incident->employeeToolListItem->toolType->id,
                    'name' => $incident->employeeToolListItem->toolType->name,
                    'unit' => $incident->employeeToolListItem->toolType->unit,
                    'category' => [
                        'id' => $incident->employeeToolListItem->toolType->category->id,
                        'name' => $incident->employeeToolListItem->toolType->category->name,
                    ],
                ],
            ] : null,
        ];
    }
}
