<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class UpdateKnowledgeSharingAction
{
    public function execute(KnowledgeSharing $knowledgeSharing, array $data): KnowledgeSharing
    {
        $knowledgeSharing->update($data);
        
        $knowledgeSharing->load('employee');
        
        return $knowledgeSharing;
    }
}
