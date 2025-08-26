<?php

namespace App\Actions\Education;

use App\Models\Education;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetEducationAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Education::with('employee');

        $this->applyFilters($query, $filters);

        return $query->orderBy('graduation_year', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['degree'])) {
            $query->where('degree', 'like', "%{$filters['degree']}%");
        }

        if (!empty($filters['field_of_study'])) {
            $query->where('field_of_study', 'like', "%{$filters['field_of_study']}%");
        }

        if (!empty($filters['institution'])) {
            $query->where('institution', 'like', "%{$filters['institution']}%");
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('degree', 'like', "%{$search}%")
                  ->orWhere('field_of_study', 'like', "%{$search}%")
                  ->orWhere('institution', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['graduation_year'])) {
            $query->where('graduation_year', $filters['graduation_year']);
        }

        if (!empty($filters['year_from'])) {
            $query->where('graduation_year', '>=', $filters['year_from']);
        }

        if (!empty($filters['year_to'])) {
            $query->where('graduation_year', '<=', $filters['year_to']);
        }

        if (!empty($filters['education_level'])) {
            $level = strtolower($filters['education_level']);
            switch ($level) {
                case 'doctorate':
                    $query->where(function($q) {
                        $q->where('degree', 'like', '%phd%')
                          ->orWhere('degree', 'like', '%doctorate%');
                    });
                    break;
                case 'masters':
                    $query->where(function($q) {
                        $q->where('degree', 'like', '%master%')
                          ->orWhere('degree', 'like', '%msc%')
                          ->orWhere('degree', 'like', '%mba%');
                    });
                    break;
                case 'bachelors':
                    $query->where(function($q) {
                        $q->where('degree', 'like', '%bachelor%')
                          ->orWhere('degree', 'like', '%bsc%')
                          ->orWhere('degree', 'like', '%ba%');
                    });
                    break;
                case 'certificate':
                    $query->where('degree', 'like', '%certificate%');
                    break;
            }
        }

        if (isset($filters['recent_graduates']) && $filters['recent_graduates']) {
            $currentYear = (int) date('Y');
            $query->whereBetween('graduation_year', [$currentYear - 2, $currentYear]);
        }
    }
}
