<?php

namespace App\Actions\Skill;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Collection;

class GetPopularSkillsAction
{
    public function execute(int $limit = 10): Collection
    {
        return Skill::withCount('employees')
                   ->having('employees_count', '>', 0)
                   ->orderBy('employees_count', 'desc')
                   ->limit($limit)
                   ->get();
    }
}
