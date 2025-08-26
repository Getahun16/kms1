<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class DeleteEmployeeAction
{
    public function execute(Employee $employee): bool
    {
        return $employee->delete();
    }
}
