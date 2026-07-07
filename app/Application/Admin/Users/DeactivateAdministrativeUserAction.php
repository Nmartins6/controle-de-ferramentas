<?php

namespace App\Application\Admin\Users;

use App\Models\User;

final class DeactivateAdministrativeUserAction
{
    public function execute(User $user): User
    {
        $user->update(['active' => false]);

        return $user;
    }
}
