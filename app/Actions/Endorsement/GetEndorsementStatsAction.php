<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;

class GetEndorsementStatsAction
{
    public function execute(): array
    {
        return [
            'total_endorsements' => Endorsement::count(),
            'endorsements_this_year' => Endorsement::whereYear('endorsement_date', now()->year)->count(),
            'endorsements_this_month' => Endorsement::whereYear('endorsement_date', now()->year)
                                                   ->whereMonth('endorsement_date', now()->month)
                                                   ->count(),
            'endorsements_by_year' => Endorsement::selectRaw('YEAR(endorsement_date) as year, COUNT(*) as count')
                                                ->whereNotNull('endorsement_date')
                                                ->groupBy('year')
                                                ->orderBy('year', 'desc')
                                                ->get(),
            'top_endorsed_employees' => Endorsement::selectRaw('employee_id, COUNT(*) as endorsements_count')
                                                  ->with('employee:id,first_name,last_name')
                                                  ->groupBy('employee_id')
                                                  ->orderBy('endorsements_count', 'desc')
                                                  ->limit(10)
                                                  ->get(),
            'top_endorsers' => Endorsement::selectRaw('endorsed_by, COUNT(*) as given_endorsements_count')
                                         ->with('endorsedBy:id,first_name,last_name')
                                         ->groupBy('endorsed_by')
                                         ->orderBy('given_endorsements_count', 'desc')
                                         ->limit(10)
                                         ->get(),
            'most_endorsed_skills' => Endorsement::selectRaw('skill_id, COUNT(*) as endorsements_count')
                                                ->with('skill:id,skill_name')
                                                ->groupBy('skill_id')
                                                ->orderBy('endorsements_count', 'desc')
                                                ->limit(10)
                                                ->get(),
            'recent_endorsements' => Endorsement::with(['employee:id,first_name,last_name', 'endorsedBy:id,first_name,last_name', 'skill:id,skill_name'])
                                               ->orderBy('endorsement_date', 'desc')
                                               ->limit(5)
                                               ->get(),
        ];
    }
}
