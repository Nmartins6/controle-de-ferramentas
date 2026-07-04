<?php

namespace App\Http\Controllers;

use App\Application\Tools\CreateToolCategoryAction;
use App\Application\Tools\DeactivateToolCategoryAction;
use App\Application\Tools\UpdateToolCategoryAction;
use App\Http\Requests\StoreToolCategoryRequest;
use App\Http\Requests\UpdateToolCategoryRequest;
use App\Models\ToolCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ToolCategoryController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', ToolCategory::class);

        return Inertia::render('Tools/Categories/Index', [
            'categories' => ToolCategory::query()
                ->withCount('toolTypes')
                ->orderBy('name')
                ->get()
                ->map(fn (ToolCategory $category): array => $this->serializeCategory($category)),
            'can' => [
                'manage' => Gate::allows('create', ToolCategory::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', ToolCategory::class);

        return Inertia::render('Tools/Categories/Create');
    }

    public function store(StoreToolCategoryRequest $request, CreateToolCategoryAction $action): RedirectResponse
    {
        Gate::authorize('create', ToolCategory::class);

        $action->execute($request->validated());

        return redirect()
            ->route('tool-categories.index')
            ->with('success', 'Categoria cadastrada com sucesso.');
    }

    public function show(ToolCategory $toolCategory): Response
    {
        Gate::authorize('view', $toolCategory);

        return Inertia::render('Tools/Categories/Show', [
            'category' => $this->serializeCategory($toolCategory->loadCount('toolTypes')),
            'can' => [
                'manage' => Gate::allows('update', $toolCategory),
            ],
        ]);
    }

    public function edit(ToolCategory $toolCategory): Response
    {
        Gate::authorize('update', $toolCategory);

        return Inertia::render('Tools/Categories/Edit', [
            'category' => $this->serializeCategory($toolCategory->loadCount('toolTypes')),
        ]);
    }

    public function update(
        UpdateToolCategoryRequest $request,
        ToolCategory $toolCategory,
        UpdateToolCategoryAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $toolCategory);

        $action->execute($toolCategory, $request->validated());

        return redirect()
            ->route('tool-categories.show', $toolCategory)
            ->with('success', 'Categoria atualizada com sucesso.');
    }

    public function deactivate(ToolCategory $toolCategory, DeactivateToolCategoryAction $action): RedirectResponse
    {
        Gate::authorize('deactivate', $toolCategory);

        $action->execute($toolCategory);

        return redirect()
            ->route('tool-categories.show', $toolCategory)
            ->with('success', 'Categoria inativada com sucesso.');
    }

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     description: string|null,
     *     active: bool,
     *     tool_types_count: int
     * }
     */
    private function serializeCategory(ToolCategory $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'description' => $category->description,
            'active' => $category->active,
            'tool_types_count' => $category->tool_types_count ?? 0,
        ];
    }
}
