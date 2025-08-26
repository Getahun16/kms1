<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;

class DeleteEmployeeSkillAction
{
    public function execute(EmployeeSkill $employeeSkill): bool
    {
        return $employeeSkill->delete();
    }
}
