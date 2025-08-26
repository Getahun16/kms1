<?php

namespace App\Actions\EmployeeSkill;

use App\Models\EmployeeSkill;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetEmployeeSkillsAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = EmployeeSkill::with(['employee', 'skill']);

        $this->applyFilters($query, $filters);

        return $query->orderBy('endorsements_count', 'desc')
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

        if (!empty($filters['proficiency_level'])) {
            $query->where('proficiency_level', $filters['proficiency_level']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            })->orWhereHas('skill', function($q) use ($search) {
                $q->where('skill_name', 'like', "%{$search}%");
            });
        }

        if (isset($filters['min_endorsements'])) {
            $query->where('endorsements_count', '>=', $filters['min_endorsements']);
        }

        if (isset($filters['max_endorsements'])) {
            $query->where('endorsements_count', '<=', $filters['max_endorsements']);
        }

        if (isset($filters['endorsed_only']) && $filters['endorsed_only']) {
            $query->where('endorsements_count', '>', 0);
        }
    }
}
