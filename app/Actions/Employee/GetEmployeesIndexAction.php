<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class GetEmployeesIndexAction
{
    public function getIndexData($request)
    {
        $employees = Employee::query();

        if ($search = $request->input('search')) {
            $employees->where('name', 'like', "%{$search}%");
        }

        $result = $employees->get();

        return [
            'success' => true,
            'employees' => $result,
        ];
    }
}
