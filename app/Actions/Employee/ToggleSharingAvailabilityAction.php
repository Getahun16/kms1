<?php

namespace App\Actions\Employee;

use App\Models\Employee;

class ToggleSharingAvailabilityAction
{
    public function execute(Employee $employee): Employee
    {
        $employee->update([
            'availability_for_sharing' => !$employee->availability_for_sharing
        ]);
        
        return $employee;
    }
}
