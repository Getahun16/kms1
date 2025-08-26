<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;

class UpdateEmployeeSkillAction
{
    public function execute(EmployeeSkill $employeeSkill, array $data): EmployeeSkill
    {
        // If updating employee_id or skill_id, check for duplicates
        if (isset($data['employee_id']) || isset($data['skill_id'])) {
            $employeeId = $data['employee_id'] ?? $employeeSkill->employee_id;
            $skillId = $data['skill_id'] ?? $employeeSkill->skill_id;
            
            $existing = EmployeeSkill::where('employee_id', $employeeId)
                                    ->where('skill_id', $skillId)
                                    ->where('id', '!=', $employeeSkill->id)
                                    ->first();
            
            if ($existing) {
                throw new \Exception('Employee already has this skill assigned.');
            }
        }
        
        $employeeSkill->update($data);
        
        $employeeSkill->load(['employee', 'skill']);
        
        return $employeeSkill;
    }
}
