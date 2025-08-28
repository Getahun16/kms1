<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class EditKnowledgeSharingAction
{
    public function execute(string $id)
    {
        $knowledgeSharing = KnowledgeSharing::find($id);
        if (!$knowledgeSharing) {
            return ['success' => false, 'message' => 'Knowledge sharing not found.'];
        }
        return ['success' => true, 'knowledgeSharing' => $knowledgeSharing];
    }
}
