<?php

namespace App\Actions\Project;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetProjectsAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Project::with('employee');

        $this->applyFilters($query, $filters);

        return $query->orderBy('start_date', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['project_name'])) {
            $query->where('project_name', 'like', "%{$filters['project_name']}%");
        }

        if (!empty($filters['role'])) {
            $query->where('role', 'like', "%{$filters['role']}%");
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('project_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('outcome', 'like', "%{$search}%");
            });
        }

        if (isset($filters['ongoing_only']) && $filters['ongoing_only']) {
            $query->whereNull('end_date');
        }

        if (isset($filters['completed_only']) && $filters['completed_only']) {
            $query->whereNotNull('end_date')
                  ->where('end_date', '<=', now());
        }

        if (!empty($filters['status'])) {
            switch ($filters['status']) {
                case 'ongoing':
                    $query->whereNull('end_date')
                          ->where('start_date', '<=', now());
                    break;
                case 'completed':
                    $query->whereNotNull('end_date')
                          ->where('end_date', '<=', now());
                    break;
                case 'upcoming':
                    $query->where('start_date', '>', now());
                    break;
            }
        }
    }
}
