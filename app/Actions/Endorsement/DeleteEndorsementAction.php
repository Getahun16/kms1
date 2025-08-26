<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;
use App\Models\EmployeeSkill;

class DeleteEndorsementAction
{
    public function execute(Endorsement $endorsement): bool
    {
        $employeeId = $endorsement->employee_id;
        $skillId = $endorsement->skill_id;
        
        $deleted = $endorsement->delete();
        
        if ($deleted) {
            // Update the endorsements count in employee_skills pivot table
            $this->updateEndorsementCount($employeeId, $skillId);
        }
        
        return $deleted;
    }

    private function updateEndorsementCount(int $employeeId, int $skillId): void
    {
        $employeeSkill = EmployeeSkill::where('employee_id', $employeeId)
                                     ->where('skill_id', $skillId)
                                     ->first();
        
        if ($employeeSkill) {
            $endorsementCount = Endorsement::where('employee_id', $employeeId)
                                          ->where('skill_id', $skillId)
                                          ->count();
            
            $employeeSkill->update(['endorsements_count' => $endorsementCount]);
        }
    }
}
