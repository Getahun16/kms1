<?php

namespace App\Actions\Employee;

class StoreEmployeeAction
{
    public function execute(array $data)
    {
        $action = new CreateEmployeeAction();
        return $action->execute($data);
    }
}
