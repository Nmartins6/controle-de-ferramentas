<?php

namespace App\Http\Controllers;

use App\Application\Tools\CreateToolTypeAction;
use App\Application\Tools\DeactivateToolTypeAction;
use App\Application\Tools\UpdateToolTypeAction;
use App\Http\Requests\StoreToolTypeRequest;
use App\Http\Requests\UpdateToolTypeRequest;
use App\Models\ToolCategory;
use App\Models\ToolType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ToolTypeController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', ToolType::class);

        return Inertia::render('Tools/Types/Index', [
            'toolTypes' => ToolType::query()
                ->with('category')
                ->join('tool_categories', 'tool_types.tool_category_id', '=', 'tool_categories.id')
                ->orderBy('tool_categories.name')
                ->orderBy('tool_types.name')
                ->select('tool_types.*')
                ->get()
                ->map(fn (ToolType $toolType): array => $this->serializeToolType($toolType)),
            'can' => [
                'manage' => Gate::allows('create', ToolType::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', ToolType::class);

        return Inertia::render('Tools/Types/Create', [
            'categories' => $this->activeCategoryOptions(),
        ]);
    }

    public function store(StoreToolTypeRequest $request, CreateToolTypeAction $action): RedirectResponse
    {
        Gate::authorize('create', ToolType::class);

        $action->execute($request->validated());

        return redirect()
            ->route('tool-types.index')
            ->with('success', 'Tipo de ferramenta cadastrado com sucesso.');
    }

    public function show(ToolType $toolType): Response
    {
        Gate::authorize('view', $toolType);

        return Inertia::render('Tools/Types/Show', [
            'toolType' => $this->serializeToolType($toolType->load('category')),
            'can' => [
                'manage' => Gate::allows('update', $toolType),
            ],
        ]);
    }

    public function edit(ToolType $toolType): Response
    {
        Gate::authorize('update', $toolType);

        return Inertia::render('Tools/Types/Edit', [
            'toolType' => $this->serializeToolType($toolType->load('category')),
            'categories' => $this->activeCategoryOptions(),
        ]);
    }

    public function update(
        UpdateToolTypeRequest $request,
        ToolType $toolType,
        UpdateToolTypeAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $toolType);

        $action->execute($toolType, $request->validated());

        return redirect()
            ->route('tool-types.show', $toolType)
            ->with('success', 'Tipo de ferramenta atualizado com sucesso.');
    }

    public function deactivate(ToolType $toolType, DeactivateToolTypeAction $action): RedirectResponse
    {
        Gate::authorize('deactivate', $toolType);

        $action->execute($toolType);

        return redirect()
            ->route('tool-types.show', $toolType)
            ->with('success', 'Tipo de ferramenta inativado com sucesso.');
    }

    /**
     * @return array<int, array{id: int, name: string}>
     */
    private function activeCategoryOptions(): array
    {
        return ToolCategory::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (ToolCategory $category): array => [
                'id' => $category->id,
                'name' => $category->name,
            ])
            ->all();
    }

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     description: string|null,
     *     unit: string,
     *     active: bool,
     *     purchase_url: string|null,
     *     notes: string|null,
     *     category: array{id: int, name: string, active: bool}
     * }
     */
    private function serializeToolType(ToolType $toolType): array
    {
        return [
            'id' => $toolType->id,
            'name' => $toolType->name,
            'description' => $toolType->description,
            'unit' => $toolType->unit,
            'active' => $toolType->active,
            'purchase_url' => $toolType->purchase_url,
            'notes' => $toolType->notes,
            'category' => [
                'id' => $toolType->category->id,
                'name' => $toolType->category->name,
                'active' => $toolType->category->active,
            ],
        ];
    }
}
