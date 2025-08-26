<?php

namespace App\Actions\Skill;

use App\Models\Skill;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetSkillsAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Skill::withCount('employees');

        $this->applyFilters($query, $filters);

        return $query->orderBy('skill_name', 'asc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where('skill_name', 'like', "%{$search}%");
        }

        if (!empty($filters['skill_name'])) {
            $query->where('skill_name', 'like', "%{$filters['skill_name']}%");
        }

        if (isset($filters['with_employees']) && $filters['with_employees']) {
            $query->has('employees');
        }

        if (isset($filters['without_employees']) && $filters['without_employees']) {
            $query->doesntHave('employees');
        }

        if (!empty($filters['min_employees'])) {
            $query->has('employees', '>=', $filters['min_employees']);
        }
    }
}
