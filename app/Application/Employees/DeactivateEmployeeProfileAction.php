<?php

namespace App\Application\Employees;

use App\Models\EmployeeProfile;

final class DeactivateEmployeeProfileAction
{
    public function execute(EmployeeProfile $employee): EmployeeProfile
    {
        $employee->update(['active' => false]);

        return $employee;
    }
}
