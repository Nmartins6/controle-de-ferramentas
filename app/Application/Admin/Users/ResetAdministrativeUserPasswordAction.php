<?php

namespace App\Application\Admin\Users;

use App\Models\User;

final class ResetAdministrativeUserPasswordAction
{
    /**
     * @param  array{password: string}  $data
     */
    public function execute(User $user, array $data): User
    {
        $user->update(['password' => $data['password']]);

        return $user;
    }
}
