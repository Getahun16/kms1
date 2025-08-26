<?php

namespace App\Actions\Project;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeProjectsAction
{
    public function execute(int $employeeId): Collection
    {
        return Project::where('employee_id', $employeeId)
                     ->with('employee')
                     ->orderBy('start_date', 'desc')
                     ->get();
    }
}
