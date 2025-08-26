<?php

namespace App\Actions\Employee;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetEmployeesAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Employee::with([
            'experiences', 'projects', 'skills', 
            'achievements', 'certifications', 
            'education', 'knowledgeSharing'
        ]);

        $this->applyFilters($query, $filters);

        return $query->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }
    }
}
