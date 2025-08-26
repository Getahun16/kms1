<?php

namespace App\Actions\Certification;

use App\Models\Certification;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeCertificationsAction
{
    public function execute(int $employeeId): Collection
    {
        return Certification::where('employee_id', $employeeId)
                           ->with('employee')
                           ->orderBy('issue_date', 'desc')
                           ->get();
    }
}

