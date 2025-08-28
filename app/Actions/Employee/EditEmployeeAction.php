<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class EditEmployeeAction
{
    public function execute(string $id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return ['success' => false, 'message' => 'Employee not found.'];
        }
        return ['success' => true, 'employee' => $employee];
    }
}
