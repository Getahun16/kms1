<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class CreateKnowledgeSharingAction
{
    public function execute(array $data): KnowledgeSharing
    {
        $knowledgeSharing = KnowledgeSharing::create($data);
        
        $knowledgeSharing->load('employee');
        
        return $knowledgeSharing;
    }
}
