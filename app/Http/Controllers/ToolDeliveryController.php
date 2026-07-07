<?php

namespace App\Http\Controllers;

use App\Application\Deliveries\CancelToolDeliveryAction;
use App\Application\Deliveries\ConfirmToolDeliveryReceiptAction;
use App\Application\Deliveries\CreateToolDeliveryAction;
use App\Application\Deliveries\RefuseToolDeliveryReceiptAction;
use App\Enums\ToolRequestStatus;
use App\Http\Requests\CancelToolDeliveryRequest;
use App\Http\Requests\ConfirmToolDeliveryReceiptRequest;
use App\Http\Requests\RefuseToolDeliveryReceiptRequest;
use App\Http\Requests\StoreToolDeliveryRequest;
use App\Models\EmployeeProfile;
use App\Models\ToolDelivery;
use App\Models\ToolDeliveryItem;
use App\Models\ToolRequest;
use App\Models\ToolType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ToolDeliveryController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', ToolDelivery::class);

        $query = ToolDelivery::query()
            ->with(['employeeProfile.user', 'employeeProfile.position', 'deliveredBy', 'toolRequest'])
            ->withCount('items')
            ->join('employee_profiles', 'tool_deliveries.employee_profile_id', '=', 'employee_profiles.id')
            ->join('users', 'employee_profiles.user_id', '=', 'users.id')
            ->orderByDesc('tool_deliveries.delivered_at')
            ->orderBy('users.name')
            ->select('tool_deliveries.*');

        $this->scopeEmployeeVisibility($query, $request);

        return Inertia::render('Deliveries/Index', [
            'deliveries' => $query
                ->get()
                ->map(fn (ToolDelivery $delivery): array => $this->serializeDelivery($delivery))
                ->all(),
            'can' => [
                'create' => Gate::allows('create', ToolDelivery::class),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', ToolDelivery::class);

        return Inertia::render('Deliveries/Create', [
            'employees' => $this->employeeOptions($request),
            'toolTypes' => $this->activeToolTypeOptions(),
            'approvedRequests' => $this->approvedRequestOptions($request),
        ]);
    }

    public function store(StoreToolDeliveryRequest $request, CreateToolDeliveryAction $action): RedirectResponse
    {
        Gate::authorize('create', ToolDelivery::class);

        $delivery = $action->execute($request->user(), $request->validated());

        return redirect()
            ->route('tool-deliveries.show', $delivery)
            ->with('success', 'Entrega registrada com sucesso.');
    }

    public function show(ToolDelivery $toolDelivery): Response
    {
        Gate::authorize('view', $toolDelivery);

        $toolDelivery->load([
            'employeeProfile.user',
            'employeeProfile.position',
            'deliveredBy',
            'confirmedBy',
            'refusedBy',
            'toolRequest',
            'items.toolType.category',
        ])->loadCount('items');

        return Inertia::render('Deliveries/Show', [
            'delivery' => $this->serializeDelivery($toolDelivery, includeItems: true),
            'can' => [
                'cancel' => Gate::allows('cancel', $toolDelivery),
                'confirm' => Gate::allows('confirm', $toolDelivery),
                'refuse' => Gate::allows('refuse', $toolDelivery),
            ],
        ]);
    }

    public function confirm(
        ConfirmToolDeliveryReceiptRequest $request,
        ToolDelivery $toolDelivery,
        ConfirmToolDeliveryReceiptAction $action,
    ): RedirectResponse {
        Gate::authorize('confirm', $toolDelivery);

        $action->execute($toolDelivery, $request->user());

        return redirect()
            ->route('tool-deliveries.show', $toolDelivery)
            ->with('success', 'Recebimento confirmado com sucesso.');
    }

    public function refuse(
        RefuseToolDeliveryReceiptRequest $request,
        ToolDelivery $toolDelivery,
        RefuseToolDeliveryReceiptAction $action,
    ): RedirectResponse {
        Gate::authorize('refuse', $toolDelivery);

        $action->execute($toolDelivery, $request->user(), $request->validated());

        return redirect()
            ->route('tool-deliveries.show', $toolDelivery)
            ->with('success', 'Recebimento recusado com sucesso.');
    }

    public function cancel(
        CancelToolDeliveryRequest $request,
        ToolDelivery $toolDelivery,
        CancelToolDeliveryAction $action,
    ): RedirectResponse {
        Gate::authorize('cancel', $toolDelivery);

        $action->execute($toolDelivery);

        return redirect()
            ->route('tool-deliveries.show', $toolDelivery)
            ->with('success', 'Entrega cancelada com sucesso.');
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
    private function employeeOptions(Request $request): array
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
     * @return array<int, array{id: int, reason: string, employee: array{id: int, name: string, tool_code: string}}>
     */
    private function approvedRequestOptions(Request $request): array
    {
        $query = ToolRequest::query()
            ->where('status', ToolRequestStatus::Approved->value)
            ->with(['employeeProfile.user'])
            ->join('employee_profiles', 'tool_requests.employee_profile_id', '=', 'employee_profiles.id')
            ->orderByDesc('tool_requests.created_at')
            ->select('tool_requests.*');

        $this->scopeEmployeeVisibility($query, $request);

        return $query
            ->get()
            ->map(fn (ToolRequest $toolRequest): array => [
                'id' => $toolRequest->id,
                'reason' => $toolRequest->reason,
                'employee' => [
                    'id' => $toolRequest->employeeProfile->id,
                    'name' => $toolRequest->employeeProfile->user->name,
                    'tool_code' => $toolRequest->employeeProfile->tool_code,
                ],
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeDelivery(ToolDelivery $delivery, bool $includeItems = false): array
    {
        $data = [
            'id' => $delivery->id,
            'status' => $delivery->status,
            'delivered_at' => $delivery->delivered_at?->toDateTimeString(),
            'confirmed_at' => $delivery->confirmed_at?->toDateTimeString(),
            'refused_at' => $delivery->refused_at?->toDateTimeString(),
            'refusal_reason' => $delivery->refusal_reason,
            'notes' => $delivery->notes,
            'items_count' => $delivery->items_count ?? $delivery->items()->count(),
            'employee' => [
                'id' => $delivery->employeeProfile->id,
                'name' => $delivery->employeeProfile->user->name,
                'email' => $delivery->employeeProfile->user->email,
                'tool_code' => $delivery->employeeProfile->tool_code,
                'active' => $delivery->employeeProfile->active,
                'position' => [
                    'id' => $delivery->employeeProfile->position->id,
                    'name' => $delivery->employeeProfile->position->name,
                ],
            ],
            'delivered_by' => [
                'id' => $delivery->deliveredBy->id,
                'name' => $delivery->deliveredBy->name,
                'email' => $delivery->deliveredBy->email,
            ],
            'confirmed_by' => $delivery->confirmedBy ? [
                'id' => $delivery->confirmedBy->id,
                'name' => $delivery->confirmedBy->name,
                'email' => $delivery->confirmedBy->email,
            ] : null,
            'refused_by' => $delivery->refusedBy ? [
                'id' => $delivery->refusedBy->id,
                'name' => $delivery->refusedBy->name,
                'email' => $delivery->refusedBy->email,
            ] : null,
            'tool_request' => $delivery->toolRequest ? [
                'id' => $delivery->toolRequest->id,
                'status' => $delivery->toolRequest->status,
                'reason' => $delivery->toolRequest->reason,
            ] : null,
        ];

        if ($includeItems) {
            $data['items'] = $delivery->items
                ->sortBy(fn (ToolDeliveryItem $item): string => $item->toolType->name)
                ->values()
                ->map(fn (ToolDeliveryItem $item): array => [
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
