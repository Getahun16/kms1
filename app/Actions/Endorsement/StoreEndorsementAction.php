<?php

namespace App\Actions\Endorsement;

class StoreEndorsementAction
{
    public function execute(array $data)
    {
        $action = new CreateEndorsementAction();
        return $action->execute($data);
    }
}
