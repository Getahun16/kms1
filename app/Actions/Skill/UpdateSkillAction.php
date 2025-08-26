<?php

namespace App\Actions\Skill;

use App\Models\Skill;

class UpdateSkillAction
{
    public function execute(Skill $skill, array $data): Skill
    {
        $skill->update($data);
        
        $skill->loadCount('employees');
        
        return $skill;
    }
}
