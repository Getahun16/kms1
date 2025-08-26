<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;
use App\Models\EmployeeSkill;

class CreateEndorsementAction
{
    public function execute(array $data): Endorsement
    {
        // Check if endorsement already exists
        $existing = Endorsement::where('employee_id', $data['employee_id'])
                              ->where('skill_id', $data['skill_id'])
                              ->where('endorsed_by', $data['endorsed_by'])
                              ->first();
        
        if ($existing) {
            throw new \Exception('You have already endorsed this employee for this skill.');
        }
        
        $endorsement = Endorsement::create($data);
        
        // Update the endorsements count in employee_skills pivot table
        $this->updateEndorsementCount($data['employee_id'], $data['skill_id']);
        
        $endorsement->load(['employee', 'endorsedBy', 'skill']);
        
        return $endorsement;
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
