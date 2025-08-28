<?php

namespace App\Actions\Education;

class StoreEducationAction
{
    public function execute(array $data)
    {
        $action = new CreateEducationAction();
        return $action->execute($data);
    }
}
