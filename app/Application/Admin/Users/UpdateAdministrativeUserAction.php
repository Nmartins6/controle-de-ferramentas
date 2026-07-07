<?php

namespace App\Application\Admin\Users;

use App\Models\User;

final class UpdateAdministrativeUserAction
{
    /**
     * @param  array{name: string, email: string, role: string, active?: bool}  $data
     */
    public function execute(User $user, array $data): User
    {
        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'active' => $data['active'] ?? $user->active,
        ]);

        return $user;
    }
}
