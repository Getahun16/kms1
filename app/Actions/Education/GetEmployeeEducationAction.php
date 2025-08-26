<?php

namespace App\Actions\Education;

use App\Models\Education;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeEducationAction
{
    public function execute(int $employeeId): Collection
    {
        return Education::where('employee_id', $employeeId)
                       ->with('employee')
                       ->orderBy('graduation_year', 'desc')
                       ->get();
    }
}
