<?php

namespace App\Actions\Project;

class StoreProjectAction
{
    public function execute(array $data)
    {
        $action = new CreateProjectAction();
        return $action->execute($data);
    }
}
