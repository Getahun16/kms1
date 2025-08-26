<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;
use Illuminate\Database\Eloquent\Collection;

class GetSkillsByEmployeeAction
{
    public function execute(int $employeeId): Collection
    {
        return EmployeeSkill::where('employee_id', $employeeId)
                           ->with(['employee', 'skill'])
                           ->orderBy('proficiency_level', 'desc')
                           ->orderBy('endorsements_count', 'desc')
                           ->get();
    }
}
