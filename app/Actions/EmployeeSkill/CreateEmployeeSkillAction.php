<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;

class CreateEmployeeSkillAction
{
    public function execute(array $data): EmployeeSkill
    {
        // Check if employee-skill combination already exists
        $existing = EmployeeSkill::where('employee_id', $data['employee_id'])
                                ->where('skill_id', $data['skill_id'])
                                ->first();
        
        if ($existing) {
            throw new \Exception('Employee already has this skill assigned.');
        }
        
        $employeeSkill = EmployeeSkill::create($data);
        
        $employeeSkill->load(['employee', 'skill']);
        
        return $employeeSkill;
    }
}
