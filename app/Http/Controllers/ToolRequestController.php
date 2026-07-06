<?php

namespace App\Http\Controllers;

use App\Application\Requests\ApproveToolRequestAction;
use App\Application\Requests\CancelToolRequestAction;
use App\Application\Requests\CreateToolRequestAction;
use App\Application\Requests\RejectToolRequestAction;
use App\Enums\Permission;
use App\Enums\ToolRequestReason;
use App\Http\Requests\ApproveToolRequestRequest;
use App\Http\Requests\CancelToolRequestRequest;
use App\Http\Requests\RejectToolRequestRequest;
use App\Http\Requests\StoreToolRequestRequest;
use App\Models\EmployeeProfile;
use App\Models\ToolRequest;
use App\Models\ToolRequestItem;
use App\Models\ToolType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ToolRequestController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', ToolRequest::class);

        $query = ToolRequest::query()
            ->with(['employeeProfile.user', 'employeeProfile.position', 'requestedBy', 'reviewedBy'])
            ->withCount('items')
            ->join('employee_profiles', 'tool_requests.employee_profile_id', '=', 'employee_profiles.id')
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderByDesc('tool_requests.created_at')
            ->orderBy('users.name')
            ->select('tool_requests.*');

        if (! $this->canViewAllRequests($request)) {
            $query->where('employee_profiles.user_id', $request->user()->id);
        }

        return Inertia::render('Requests/Index', [
            'requests' => $query
                ->get()
                ->map(fn (ToolRequest $toolRequest): array => $this->serializeRequest($toolRequest))
                ->all(),
            'can' => [
                'create' => Gate::allows('create', ToolRequest::class),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', ToolRequest::class);

        return Inertia::render('Requests/Create', [
            'employees' => $this->employeeOptions($request),
            'toolTypes' => $this->activeToolTypeOptions(),
            'reasons' => ToolRequestReason::values(),
        ]);
    }

    public function store(StoreToolRequestRequest $request, CreateToolRequestAction $action): RedirectResponse
    {
        Gate::authorize('create', ToolRequest::class);

        $toolRequest = $action->execute($request->user(), $request->validated());

        return redirect()
            ->route('tool-requests.show', $toolRequest)
            ->with('success', 'Requisicao criada com sucesso.');
    }

    public function show(ToolRequest $toolRequest): Response
    {
        Gate::authorize('view', $toolRequest);

        $toolRequest->load([
            'employeeProfile.user',
            'employeeProfile.position',
            'requestedBy',
            'reviewedBy',
            'items.toolType.category',
        ])->loadCount('items');

        return Inertia::render('Requests/Show', [
            'request' => $this->serializeRequest($toolRequest, includeItems: true),
            'can' => [
                'approve' => Gate::allows('approve', $toolRequest),
                'reject' => Gate::allows('reject', $toolRequest),
                'cancel' => Gate::allows('cancel', $toolRequest),
            ],
        ]);
    }

    public function approve(
        ApproveToolRequestRequest $request,
        ToolRequest $toolRequest,
        ApproveToolRequestAction $action,
    ): RedirectResponse {
        Gate::authorize('approve', $toolRequest);

        $action->execute($toolRequest, $request->user());

        return redirect()
            ->route('tool-requests.show', $toolRequest)
            ->with('success', 'Requisicao aprovada com sucesso.');
    }

    public function reject(
        RejectToolRequestRequest $request,
        ToolRequest $toolRequest,
        RejectToolRequestAction $action,
    ): RedirectResponse {
        Gate::authorize('reject', $toolRequest);

        $action->execute($toolRequest, $request->user(), $request->validated());

        return redirect()
            ->route('tool-requests.show', $toolRequest)
            ->with('success', 'Requisicao recusada com sucesso.');
    }

    public function cancel(
        CancelToolRequestRequest $request,
        ToolRequest $toolRequest,
        CancelToolRequestAction $action,
    ): RedirectResponse {
        Gate::authorize('cancel', $toolRequest);

        $action->execute($toolRequest);

        return redirect()
            ->route('tool-requests.show', $toolRequest)
            ->with('success', 'Requisicao cancelada com sucesso.');
    }

    private function canViewAllRequests(Request $request): bool
    {
        return $request->user()->hasPermission(Permission::ViewRequests)
            || $request->user()->hasPermission(Permission::ManageRequests);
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

        if (! $request->user()->hasPermission(Permission::ManageRequests)) {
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
                'unit' => $toolType->unit,
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeRequest(ToolRequest $request, bool $includeItems = false): array
    {
        $data = [
            'id' => $request->id,
            'status' => $request->status,
            'reason' => $request->reason,
            'notes' => $request->notes,
            'reviewed_at' => $request->reviewed_at?->toDateTimeString(),
            'review_notes' => $request->review_notes,
            'created_at' => $request->created_at?->toDateTimeString(),
            'items_count' => $request->items_count ?? $request->items()->count(),
            'employee' => [
                'id' => $request->employeeProfile->id,
                'name' => $request->employeeProfile->user->name,
                'email' => $request->employeeProfile->user->email,
                'tool_code' => $request->employeeProfile->tool_code,
                'active' => $request->employeeProfile->active,
                'position' => [
                    'id' => $request->employeeProfile->position->id,
                    'name' => $request->employeeProfile->position->name,
                ],
            ],
            'requested_by' => [
                'id' => $request->requestedBy->id,
                'name' => $request->requestedBy->name,
                'email' => $request->requestedBy->email,
            ],
            'reviewed_by' => $request->reviewedBy ? [
                'id' => $request->reviewedBy->id,
                'name' => $request->reviewedBy->name,
                'email' => $request->reviewedBy->email,
            ] : null,
        ];

        if ($includeItems) {
            $data['items'] = $request->items
                ->sortBy(fn (ToolRequestItem $item): string => $item->toolType->name)
                ->values()
                ->map(fn (ToolRequestItem $item): array => [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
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
