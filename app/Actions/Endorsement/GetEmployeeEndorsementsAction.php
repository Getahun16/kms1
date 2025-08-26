<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeEndorsementsAction
{
    public function execute(int $employeeId): Collection
    {
        return Endorsement::where('employee_id', $employeeId)
                         ->with(['employee', 'endorsedBy', 'skill'])
                         ->orderBy('endorsement_date', 'desc')
                         ->get();
    }
}
