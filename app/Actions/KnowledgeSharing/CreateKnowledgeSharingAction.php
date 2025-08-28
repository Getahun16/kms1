<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class CreateKnowledgeSharingAction
{
    public function execute(array $data)
    {
        $knowledgeSharing = KnowledgeSharing::create($data);
        return [
            'success' => (bool)$knowledgeSharing,
            'knowledgeSharing' => $knowledgeSharing,
            'message' => $knowledgeSharing ? 'Knowledge sharing created successfully.' : 'Failed to create knowledge sharing.',
        ];
    }
}
