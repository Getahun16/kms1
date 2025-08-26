<?php

namespace App\Actions\Skill;

use App\Models\Skill;

class CreateSkillAction
{
    public function execute(array $data): Skill
    {
        $skill = Skill::create($data);
        
        $skill->loadCount('employees');
        
        return $skill;
    }
}
