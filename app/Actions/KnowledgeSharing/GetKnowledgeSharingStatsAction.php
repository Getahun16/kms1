<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;

class GetKnowledgeSharingStatsAction
{
    public function execute(): array
    {
        return [
            'total_shared_documents' => KnowledgeSharing::count(),
            'documents_this_year' => KnowledgeSharing::whereYear('date_shared', now()->year)->count(),
            'documents_this_month' => KnowledgeSharing::whereYear('date_shared', now()->year)
                                                     ->whereMonth('date_shared', now()->month)
                                                     ->count(),
            'documents_with_links' => KnowledgeSharing::whereNotNull('link')->count(),
            'documents_by_type' => KnowledgeSharing::selectRaw('document_type, COUNT(*) as count')
                                                  ->whereNotNull('document_type')
                                                  ->groupBy('document_type')
                                                  ->orderBy('count', 'desc')
                                                  ->get(),
            'documents_by_year' => KnowledgeSharing::selectRaw('YEAR(date_shared) as year, COUNT(*) as count')
                                                  ->whereNotNull('date_shared')
                                                  ->groupBy('year')
                                                  ->orderBy('year', 'desc')
                                                  ->get(),
            'top_contributors' => KnowledgeSharing::selectRaw('employee_id, COUNT(*) as documents_count')
                                                 ->with('employee:id,first_name,last_name')
                                                 ->groupBy('employee_id')
                                                 ->orderBy('documents_count', 'desc')
                                                 ->limit(10)
                                                 ->get(),
            'recent_shares' => KnowledgeSharing::with('employee:id,first_name,last_name')
                                              ->orderBy('date_shared', 'desc')
                                              ->limit(5)
                                              ->get(),
        ];
    }
}
