<?php

namespace App\Actions\Achievement;

use App\Models\Achievement;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeAchievementsAction
{
    public function execute(int $employeeId): Collection
    {
        return Achievement::where('employee_id', $employeeId)
                         ->with('employee')
                         ->orderBy('date_awarded', 'desc')
                         ->orderBy('created_at', 'desc')
                         ->get();
    }
}
