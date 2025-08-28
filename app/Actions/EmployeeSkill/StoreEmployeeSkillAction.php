<?php

namespace App\Actions\EmployeeSkill;

class StoreEmployeeSkillAction
{
    public function execute(array $data)
    {
        $action = new CreateEmployeeSkillAction();
        return $action->execute($data);
    }
}
