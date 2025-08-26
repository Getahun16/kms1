<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class CreateEmployeeAction
{
    public function execute(array $data): Employee
    {
        $employee = Employee::create($data);
        
        $employee->load([
            'experiences', 'projects', 'skills', 
            'achievements', 'certifications', 
            'education', 'knowledgeSharing'
        ]);
        
        return $employee;
    }
}
