<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;

class GetEmployeeSkillsIndexAction
{
    public function getIndexData($request)
    {
        $employeeSkills = EmployeeSkill::query();

        if ($search = $request->input('search')) {
            $employeeSkills->where('skill_name', 'like', "%{$search}%");
        }

        $result = $employeeSkills->get();

        return [
            'success' => true,
            'employeeSkills' => $result,
        ];
    }
}
