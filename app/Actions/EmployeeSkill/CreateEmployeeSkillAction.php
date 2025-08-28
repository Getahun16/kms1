<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;

class CreateEmployeeSkillAction
{
    public function execute(array $data)
    {
        $employeeSkill = EmployeeSkill::create($data);
        return [
            'success' => (bool)$employeeSkill,
            'employeeSkill' => $employeeSkill,
            'message' => $employeeSkill ? 'Employee skill created successfully.' : 'Failed to create employee skill.',
        ];
    }
}
