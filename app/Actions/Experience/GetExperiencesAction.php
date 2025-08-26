<?php

namespace App\Actions\Experience;

use App\Models\Experience;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetExperiencesAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Experience::with('employee');

        $this->applyFilters($query, $filters);

        return $query->orderBy('start_date', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['company'])) {
            $query->where('company_name', 'like', "%{$filters['company']}%");
        }

        if (!empty($filters['position'])) {
            $query->where('position', 'like', "%{$filters['position']}%");
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('responsibilities', 'like', "%{$search}%");
            });
        }

        if (isset($filters['current_only']) && $filters['current_only']) {
            $query->whereNull('end_date');
        }
    }
}
