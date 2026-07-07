<?php

namespace App\Application\Admin\Users;

use App\Models\User;

final class CreateAdministrativeUserAction
{
    /**
     * @param  array{name: string, email: string, role: string, password: string}  $data
     */
    public function execute(array $data): User
    {
        return User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'email_verified_at' => now(),
            'password' => $data['password'],
            'role' => $data['role'],
            'active' => true,
        ]);
    }
}
