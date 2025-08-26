<?php

namespace App\Actions\Skill;

use App\Models\Skill;

class DeleteSkillAction
{
    public function execute(Skill $skill): bool
    {
        // Check if skill is associated with any employees
        if ($skill->employees()->exists()) {
            throw new \Exception('Cannot delete skill that is associated with employees.');
        }
        
        return $skill->delete();
    }
}
