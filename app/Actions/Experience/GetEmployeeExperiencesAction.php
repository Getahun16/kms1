<?php

namespace App\Actions\Experience;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeExperiencesAction
{
    public function execute(int $employeeId): Collection
    {
        return Experience::where('employee_id', $employeeId)
                        ->with('employee')
                        ->orderBy('start_date', 'desc')
                        ->get();
    }
}
