<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class UpdateEmployeeAction
{
    public function execute(Employee $employee, array $data): Employee
    {
        $employee->update($data);
        
        $employee->load([
            'experiences', 'projects', 'skills', 
            'achievements', 'certifications', 
            'education', 'knowledgeSharing'
        ]);
        
        return $employee;
    }
}
