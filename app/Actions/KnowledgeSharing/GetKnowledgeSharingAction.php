<?php

namespace App\Actions\KnowledgeSharing;

use App\Models\KnowledgeSharing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetKnowledgeSharingAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = KnowledgeSharing::with('employee');

        $this->applyFilters($query, $filters);

        return $query->orderBy('date_shared', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['document_title'])) {
            $query->where('document_title', 'like', "%{$filters['document_title']}%");
        }

        if (!empty($filters['document_type'])) {
            $query->where('document_type', 'like', "%{$filters['document_type']}%");
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('document_title', 'like', "%{$search}%")
                  ->orWhere('document_type', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['year'])) {
            $query->whereYear('date_shared', $filters['year']);
        }

        if (!empty($filters['month'])) {
            $query->whereMonth('date_shared', $filters['month']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('date_shared', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('date_shared', '<=', $filters['date_to']);
        }

        if (isset($filters['has_link']) && $filters['has_link']) {
            $query->whereNotNull('link');
        }

        if (isset($filters['no_link']) && $filters['no_link']) {
            $query->whereNull('link');
        }

        if (isset($filters['recent_only']) && $filters['recent_only']) {
            $query->where('date_shared', '>=', now()->subMonths(3));
        }

        if (!empty($filters['document_category'])) {
            $category = strtolower($filters['document_category']);
            switch ($category) {
                case 'tutorial':
                    $query->where(function($q) {
                        $q->where('document_type', 'like', '%tutorial%')
                          ->orWhere('document_type', 'like', '%guide%');
                    });
                    break;
                case 'presentation':
                    $query->where(function($q) {
                        $q->where('document_type', 'like', '%presentation%')
                          ->orWhere('document_type', 'like', '%slide%');
                    });
                    break;
                case 'documentation':
                    $query->where(function($q) {
                        $q->where('document_type', 'like', '%document%')
                          ->orWhere('document_type', 'like', '%doc%');
                    });
                    break;
                case 'video':
                    $query->where(function($q) {
                        $q->where('document_type', 'like', '%video%')
                          ->orWhere('document_type', 'like', '%recording%');
                    });
                    break;
            }
        }
    }
}
