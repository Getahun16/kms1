<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class GetKnowledgeSharingIndexAction
{
    public function getIndexData($request)
    {
        $knowledgeSharing = KnowledgeSharing::query();

        if ($search = $request->input('search')) {
            $knowledgeSharing->where('document_title', 'like', "%{$search}%");
        }

        $result = $knowledgeSharing->get();

        return [
            'success' => true,
            'knowledgeSharing' => $result,
        ];
    }
}
