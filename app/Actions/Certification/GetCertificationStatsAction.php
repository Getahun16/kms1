<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class GetCertificationStatsAction
{
    public function execute(): array
    {
        $now = now();
        
        return [
            'total_certifications' => Certification::count(),
            'valid_certifications' => Certification::where(function($q) use ($now) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>=', $now);
            })->count(),
            'expired_certifications' => Certification::where('expiry_date', '<', $now)->count(),
            'expiring_soon' => Certification::where('expiry_date', '>=', $now)
                                           ->where('expiry_date', '<=', $now->copy()->addDays(30))
                                           ->count(),
            'no_expiry_certifications' => Certification::whereNull('expiry_date')->count(),
            'certifications_this_year' => Certification::whereYear('date_issued', $now->year)->count(),
            'top_organizations' => Certification::selectRaw('issuing_organization, COUNT(*) as count')
                                               ->whereNotNull('issuing_organization')
                                               ->groupBy('issuing_organization')
                                               ->orderBy('count', 'desc')
                                               ->limit(10)
                                               ->get(),
            'recent_certifications' => Certification::with('employee:id,first_name,last_name')
                                                   ->orderBy('date_issued', 'desc')
                                                   ->limit(5)
                                                   ->get(),
        ];
    }
}
