<?php

namespace App\Actions\Skill;

use App\Models\Skill;

class CreateSkillAction
{
    public function execute(array $data)
    {
        $skill = Skill::create($data);
        return [
            'success' => (bool)$skill,
            'skill' => $skill,
            'message' => $skill ? 'Skill created successfully.' : 'Failed to create skill.',
        ];
    }
}
