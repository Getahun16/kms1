<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class CreateEmployeeAction
{
    public function execute(array $data)
    {
        $employee = Employee::create($data);
        return [
            'success' => (bool)$employee,
            'employee' => $employee,
            'message' => $employee ? 'Employee created successfully.' : 'Failed to create employee.',
        ];
    }
}
