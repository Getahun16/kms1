<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;
use App\Models\EmployeeSkill;

class UpdateEndorsementAction
{
    public function execute(Endorsement $endorsement, array $data): Endorsement
    {
        $oldEmployeeId = $endorsement->employee_id;
        $oldSkillId = $endorsement->skill_id;
        
        // Check for duplicate endorsements if employee_id, skill_id, or endorsed_by is being updated
        if (isset($data['employee_id']) || isset($data['skill_id']) || isset($data['endorsed_by'])) {
            $employeeId = $data['employee_id'] ?? $endorsement->employee_id;
            $skillId = $data['skill_id'] ?? $endorsement->skill_id;
            $endorsedBy = $data['endorsed_by'] ?? $endorsement->endorsed_by;
            
            $existing = Endorsement::where('employee_id', $employeeId)
                                  ->where('skill_id', $skillId)
                                  ->where('endorsed_by', $endorsedBy)
                                  ->where('id', '!=', $endorsement->id)
                                  ->first();
            
            if ($existing) {
                throw new \Exception('This endorsement combination already exists.');
            }
        }
        
        $endorsement->update($data);
        
        // Update endorsement counts if employee_id or skill_id changed
        if (isset($data['employee_id']) || isset($data['skill_id'])) {
            // Update old combination count
            $this->updateEndorsementCount($oldEmployeeId, $oldSkillId);
            // Update new combination count
            $this->updateEndorsementCount($endorsement->employee_id, $endorsement->skill_id);
        }
        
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
