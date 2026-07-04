<?php

namespace App\Http\Controllers;

use App\Application\Positions\CreatePositionAction;
use App\Application\Positions\DeactivatePositionAction;
use App\Application\Positions\UpdatePositionAction;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PositionController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', Position::class);

        return Inertia::render('Positions/Index', [
            'positions' => Position::query()
                ->orderBy('name')
                ->get()
                ->map(fn (Position $position): array => $this->serializePosition($position)),
            'can' => [
                'manage' => Gate::allows('create', Position::class),
            ],
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Position::class);

        return Inertia::render('Positions/Create');
    }

    public function store(StorePositionRequest $request, CreatePositionAction $action): RedirectResponse
    {
        Gate::authorize('create', Position::class);

        $action->execute($request->validated());

        return redirect()
            ->route('positions.index')
            ->with('success', 'Cargo cadastrado com sucesso.');
    }

    public function edit(Position $position): Response
    {
        Gate::authorize('update', $position);

        return Inertia::render('Positions/Edit', [
            'position' => $this->serializePosition($position),
        ]);
    }

    public function update(
        UpdatePositionRequest $request,
        Position $position,
        UpdatePositionAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $position);

        $action->execute($position, $request->validated());

        return redirect()
            ->route('positions.index')
            ->with('success', 'Cargo atualizado com sucesso.');
    }

    public function deactivate(Position $position, DeactivatePositionAction $action): RedirectResponse
    {
        Gate::authorize('deactivate', $position);

        $action->execute($position);

        return redirect()
            ->route('positions.index')
            ->with('success', 'Cargo inativado com sucesso.');
    }

    /**
     * @return array{id: int, name: string, description: string|null, active: bool}
     */
    private function serializePosition(Position $position): array
    {
        return [
            'id' => $position->id,
            'name' => $position->name,
            'description' => $position->description,
            'active' => $position->active,
        ];
    }
}
