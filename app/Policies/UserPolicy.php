<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $target): bool
    {
        return $user->isAdmin() && $this->isAdministrative($target);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isAdmin() && $this->isAdministrative($target);
    }

    public function deactivate(User $user, User $target): bool
    {
        return $user->isAdmin()
            && $this->isAdministrative($target)
            && ! $user->is($target);
    }

    public function resetPassword(User $user, User $target): bool
    {
        return $user->isAdmin() && $this->isAdministrative($target);
    }

    public function delete(User $user, User $target): bool
    {
        return false;
    }

    public function restore(User $user, User $target): bool
    {
        return false;
    }

    public function forceDelete(User $user, User $target): bool
    {
        return false;
    }

    private function isAdministrative(User $target): bool
    {
        return in_array($target->role, [
            UserRole::Admin,
            UserRole::Manager,
            UserRole::Pcm,
        ], true);
    }
}
