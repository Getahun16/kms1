<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class UpdateEmployeeAction
{
    public function execute(string $id, array $data)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return ['success' => false, 'message' => 'Employee not found.'];
        }
        $employee->update($data);
        return ['success' => true, 'employee' => $employee, 'message' => 'Employee updated successfully.'];
    }
}
