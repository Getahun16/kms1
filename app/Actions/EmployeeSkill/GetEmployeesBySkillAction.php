<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeesBySkillAction
{
    public function execute(int $skillId): Collection
    {
        return EmployeeSkill::where('skill_id', $skillId)
                           ->with(['employee', 'skill'])
                           ->orderBy('proficiency_level', 'desc')
                           ->orderBy('endorsements_count', 'desc')
                           ->get();
    }
}
