<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;

class EndorseSkillAction
{
    public function execute(EmployeeSkill $employeeSkill): EmployeeSkill
    {
        $employeeSkill->increment('endorsements_count');
        
        $employeeSkill->load(['employee', 'skill']);
        
        return $employeeSkill;
    }
}
