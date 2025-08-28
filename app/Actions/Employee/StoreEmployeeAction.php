<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class StoreEmployeeAction
{
    public function execute(array $data): array
    {
        try {
            $employee = Employee::create($data);
            return [
                'success' => true,
                'message' => 'Employee created successfully.',
                'employee' => $employee,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
