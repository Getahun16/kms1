<?php

namespace App\Actions\Achievement;

use App\Models\Achievement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetAchievementsAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Achievement::with('employee');

        $this->applyFilters($query, $filters);

        return $query->orderBy('date_awarded', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['title'])) {
            $query->where('title', 'like', "%{$filters['title']}%");
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['year'])) {
            $query->whereYear('date_awarded', $filters['year']);
        }

        if (!empty($filters['month'])) {
            $query->whereMonth('date_awarded', $filters['month']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('date_awarded', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('date_awarded', '<=', $filters['date_to']);
        }

        if (isset($filters['recent_only']) && $filters['recent_only']) {
            $query->where('date_awarded', '>=', now()->subMonths(6));
        }
    }
}
