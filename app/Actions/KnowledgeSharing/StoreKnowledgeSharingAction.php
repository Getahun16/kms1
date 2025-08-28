<?php

namespace App\Actions\KnowledgeSharing;

class StoreKnowledgeSharingAction
{
    public function execute(array $data)
    {
        $action = new CreateKnowledgeSharingAction();
        return $action->execute($data);
    }
}
