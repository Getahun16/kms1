<?php

namespace App\Actions\Certification;

use App\Models\Certification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class GetCertificationsAction
{
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Certification::with('employee');

        $this->applyFilters($query, $filters);

        return $query->orderBy('issue_date', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate($filters['per_page'] ?? 15);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['certification_name'])) {
            $query->where('certification_name', 'like', "%{$filters['certification_name']}%");
        }

        if (!empty($filters['issuing_organization'])) {
            $query->where('issuing_organization', 'like', "%{$filters['issuing_organization']}%");
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('certification_name', 'like', "%{$search}%")
                  ->orWhere('issuing_organization', 'like', "%{$search}%")
                  ->orWhere('credential_id', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status'])) {
            switch ($filters['status']) {
                case 'expired':
                    $query->where('expiry_date', '<', now());
                    break;
                case 'expiring_soon':
                    $query->where('expiry_date', '>', now())
                          ->where('expiry_date', '<=', now()->addDays(30));
                    break;
                case 'valid':
                    $query->where(function($q) {
                        $q->whereNull('expiry_date')
                          ->orWhere('expiry_date', '>', now()->addDays(30));
                    });
                    break;
                case 'no_expiry':
                    $query->whereNull('expiry_date');
                    break;
            }
        }

        if (!empty($filters['year'])) {
            $query->whereYear('issue_date', $filters['year']);
        }
    }
}
