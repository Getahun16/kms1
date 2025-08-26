<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class DeleteKnowledgeSharingAction
{
    public function execute(KnowledgeSharing $knowledgeSharing): bool
    {
        return $knowledgeSharing->delete();
    }
}
