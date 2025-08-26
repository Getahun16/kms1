<?php

namespace App\Actions\Skill;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Collection;

class GetSkillsByEmployeeAction
{
    public function execute(int $employeeId): Collection
    {
        return Skill::whereHas('employees', function($query) use ($employeeId) {
            $query->where('employee_id', $employeeId);
        })->with(['employees' => function($query) use ($employeeId) {
            $query->where('employee_id', $employeeId);
        }])->get();
    }
}
