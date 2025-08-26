<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetEndorsementsAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Endorsement::with(['employee', 'endorsedBy', 'skill']);

        $this->applyFilters($query, $filters);

        return $query->orderBy('endorsement_date', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['skill_id'])) {
            $query->where('skill_id', $filters['skill_id']);
        }

        if (!empty($filters['endorsed_by'])) {
            $query->where('endorsed_by', $filters['endorsed_by']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->whereHas('employee', function($subQ) use ($search) {
                    $subQ->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhereHas('endorsedBy', function($subQ) use ($search) {
                    $subQ->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhereHas('skill', function($subQ) use ($search) {
                    $subQ->where('skill_name', 'like', "%{$search}%");
                });
            });
        }

        if (!empty($filters['year'])) {
            $query->whereYear('endorsement_date', $filters['year']);
        }

        if (!empty($filters['month'])) {
            $query->whereMonth('endorsement_date', $filters['month']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('endorsement_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('endorsement_date', '<=', $filters['date_to']);
        }

        if (isset($filters['recent_only']) && $filters['recent_only']) {
            $query->where('endorsement_date', '>=', now()->subMonths(3));
        }
    }
}
