<?php

namespace App\Actions\Skill;

class StoreSkillAction
{
    public function execute(array $data)
    {
        $action = new CreateSkillAction();
        return $action->execute($data);
    }
}
