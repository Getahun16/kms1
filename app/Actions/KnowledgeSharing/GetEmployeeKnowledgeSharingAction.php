<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;
use Illuminate\Database\Eloquent\Collection;

class GetEmployeeKnowledgeSharingAction
{
    public function execute(int $employeeId): Collection
    {
        return KnowledgeSharing::where('employee_id', $employeeId)
                              ->with('employee')
                              ->orderBy('date_shared', 'desc')
                              ->orderBy('created_at', 'desc')
                              ->get();
    }
}
