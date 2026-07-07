<?php

namespace App\Http\Controllers\Admin;

use App\Application\Admin\Users\CreateAdministrativeUserAction;
use App\Application\Admin\Users\DeactivateAdministrativeUserAction;
use App\Application\Admin\Users\ResetAdministrativeUserPasswordAction;
use App\Application\Admin\Users\UpdateAdministrativeUserAction;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetAdministrativeUserPasswordRequest;
use App\Http\Requests\Admin\StoreAdministrativeUserRequest;
use App\Http\Requests\Admin\UpdateAdministrativeUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AdministrativeUserController extends Controller
{
    public function index(): Response
    {
        Gate::authorize('viewAny', User::class);

        return Inertia::render('Admin/Users/Index', [
            'users' => User::query()
                ->administrative()
                ->orderBy('role')
                ->orderBy('name')
                ->get()
                ->map(fn (User $user): array => $this->serializeUser($user)),
            'roles' => $this->roleOptions(),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', User::class);

        return Inertia::render('Admin/Users/Create', [
            'roles' => $this->roleOptions(),
        ]);
    }

    public function store(
        StoreAdministrativeUserRequest $request,
        CreateAdministrativeUserAction $action,
    ): RedirectResponse {
        Gate::authorize('create', User::class);

        $action->execute($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuário administrativo cadastrado com sucesso.');
    }

    public function edit(User $user): Response
    {
        Gate::authorize('update', $user);

        return Inertia::render('Admin/Users/Edit', [
            'user' => $this->serializeUser($user),
            'roles' => $this->roleOptions(),
            'can' => [
                'deactivate' => Gate::allows('deactivate', $user),
                'resetPassword' => Gate::allows('resetPassword', $user),
            ],
        ]);
    }

    public function update(
        UpdateAdministrativeUserRequest $request,
        User $user,
        UpdateAdministrativeUserAction $action,
    ): RedirectResponse {
        Gate::authorize('update', $user);

        $action->execute($user, $request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuário administrativo atualizado com sucesso.');
    }

    public function deactivate(User $user, DeactivateAdministrativeUserAction $action): RedirectResponse
    {
        Gate::authorize('deactivate', $user);

        $action->execute($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuário administrativo inativado com sucesso.');
    }

    public function resetPassword(
        ResetAdministrativeUserPasswordRequest $request,
        User $user,
        ResetAdministrativeUserPasswordAction $action,
    ): RedirectResponse {
        Gate::authorize('resetPassword', $user);

        $action->execute($user, $request->validated());

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('success', 'Senha redefinida com sucesso.');
    }

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     email: string,
     *     role: string,
     *     role_label: string,
     *     active: bool,
     *     is_current_user: bool
     * }
     */
    private function serializeUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'role_label' => $this->roleLabel($user->role),
            'active' => $user->active,
            'is_current_user' => auth()->id() === $user->id,
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function roleOptions(): array
    {
        return collect([
            UserRole::Admin,
            UserRole::Manager,
            UserRole::Pcm,
        ])
            ->map(fn (UserRole $role): array => [
                'value' => $role->value,
                'label' => $this->roleLabel($role),
            ])
            ->values()
            ->all();
    }

    private function roleLabel(UserRole $role): string
    {
        return match ($role) {
            UserRole::Admin => 'Admin',
            UserRole::Manager => 'Gestor',
            UserRole::Pcm => 'PCM',
            UserRole::Maintainer => 'Manutentor',
        };
    }
}
