<?php

namespace App\Http\Controllers;

use App\Application\ToolLists\AddStandardToolKitItemAction;
use App\Application\ToolLists\CreateStandardToolKitAction;
use App\Application\ToolLists\DeactivateStandardToolKitAction;
use App\Application\ToolLists\RemoveStandardToolKitItemAction;
use App\Application\ToolLists\UpdateStandardToolKitAction;
use App\Application\ToolLists\UpdateStandardToolKitItemAction;
use App\Http\Requests\StoreStandardToolKitItemRequest;
use App\Http\Requests\StoreStandardToolKitRequest;
use App\Http\Requests\UpdateStandardToolKitItemRequest;
use App\Http\Requests\UpdateStandardToolKitRequest;
use App\Models\Position;
use App\Models\StandardToolKit;
use App\Models\StandardToolKitItem;
use App\Models\ToolType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class StandardToolKitController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', StandardToolKit::class);

        return Inertia::render('ToolLists/StandardKits/Index', [
            'kits' => StandardToolKit::query()
                ->with('position')
                ->withCount('items')
                ->join('positions', 'standard_tool_kits.position_id', '=', 'positions.id')
                ->orderBy('positions.name')
                ->orderBy('standard_tool_kits.name')
                ->select('standard_tool_kits.*')
                ->get()
                ->map(fn (StandardToolKit $kit): array => $this->serializeKit($kit)),
            'can' => [
                'manage' => Gate::allows('create', StandardToolKit::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', StandardToolKit::class);

        return Inertia::render('ToolLists/StandardKits/Create', [
            'positions' => $this->activePositionOptions(),
        ]);
    }

    public function store(StoreStandardToolKitRequest $request, CreateStandardToolKitAction $action): RedirectResponse
    {
        Gate::authorize('create', StandardToolKit::class);

        $action->execute($request->validated());

        return redirect()
            ->route('standard-tool-kits.index')
            ->with('success', 'Lista padrao cadastrada com sucesso.');
    }

    public function show(StandardToolKit $standardToolKit): Response
    {
        Gate::authorize('view', $standardToolKit);

        return Inertia::render('ToolLists/StandardKits/Show', [
            'kit' => $this->serializeKit(
                $standardToolKit->load(['position', 'items.toolType.category'])->loadCount('items'),
                includeItems: true,
            ),
            'toolTypes' => $this->activeToolTypeOptions(),
            'can' => [
                'manage' => Gate::allows('update', $standardToolKit),
            ],
        ]);
    }

    public function edit(StandardToolKit $standardToolKit): Response
    {
        Gate::authorize('update', $standardToolKit);

        return Inertia::render('ToolLists/StandardKits/Edit', [
            'kit' => $this->serializeKit($standardToolKit->load('position')->loadCount('items')),
            'positions' => $this->activePositionOptions(),
        ]);
    }

    public function update(
        UpdateStandardToolKitRequest $request,
        StandardToolKit $standardToolKit,
        UpdateStandardToolKitAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $standardToolKit);

        $action->execute($standardToolKit, $request->validated());

        return redirect()
            ->route('standard-tool-kits.show', $standardToolKit)
            ->with('success', 'Lista padrao atualizada com sucesso.');
    }

    public function deactivate(
        StandardToolKit $standardToolKit,
        DeactivateStandardToolKitAction $action,
    ): RedirectResponse {
        Gate::authorize('deactivate', $standardToolKit);

        $action->execute($standardToolKit);

        return redirect()
            ->route('standard-tool-kits.show', $standardToolKit)
            ->with('success', 'Lista padrao inativada com sucesso.');
    }

    public function storeItem(
        StoreStandardToolKitItemRequest $request,
        StandardToolKit $standardToolKit,
        AddStandardToolKitItemAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $standardToolKit);

        $action->execute($standardToolKit, $request->validated());

        return redirect()
            ->route('standard-tool-kits.show', $standardToolKit)
            ->with('success', 'Item adicionado com sucesso.');
    }

    public function updateItem(
        UpdateStandardToolKitItemRequest $request,
        StandardToolKit $standardToolKit,
        StandardToolKitItem $item,
        UpdateStandardToolKitItemAction $action,
    ): RedirectResponse {
        $this->ensureItemBelongsToKit($standardToolKit, $item);
        Gate::authorize('update', $standardToolKit);

        $action->execute($item, $request->validated());

        return redirect()
            ->route('standard-tool-kits.show', $standardToolKit)
            ->with('success', 'Item atualizado com sucesso.');
    }

    public function destroyItem(
        StandardToolKit $standardToolKit,
        StandardToolKitItem $item,
        RemoveStandardToolKitItemAction $action,
    ): RedirectResponse {
        $this->ensureItemBelongsToKit($standardToolKit, $item);
        Gate::authorize('update', $standardToolKit);

        $action->execute($item);

        return redirect()
            ->route('standard-tool-kits.show', $standardToolKit)
            ->with('success', 'Item removido com sucesso.');
    }

    private function ensureItemBelongsToKit(StandardToolKit $kit, StandardToolKitItem $item): void
    {
        abort_unless($item->standard_tool_kit_id === $kit->id, 404);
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
    private function serializeKit(StandardToolKit $kit, bool $includeItems = false): array
    {
        $data = [
            'id' => $kit->id,
            'name' => $kit->name,
            'description' => $kit->description,
            'active' => $kit->active,
            'is_primary' => $kit->is_primary,
            'items_count' => $kit->items_count ?? $kit->items()->count(),
            'position' => [
                'id' => $kit->position->id,
                'name' => $kit->position->name,
                'active' => $kit->position->active,
            ],
        ];

        if ($includeItems) {
            $data['items'] = $kit->items
                ->sortBy(fn (StandardToolKitItem $item): string => $item->toolType->name)
                ->values()
                ->map(fn (StandardToolKitItem $item): array => [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'required' => $item->required,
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
