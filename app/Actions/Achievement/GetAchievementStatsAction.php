<?php

namespace App\Actions\Achievement;

use App\Models\Achievement;

class GetAchievementStatsAction
{
    public function execute(): array
    {
        return [
            'total_achievements' => Achievement::count(),
            'achievements_this_year' => Achievement::whereYear('date_awarded', now()->year)->count(),
            'achievements_this_month' => Achievement::whereYear('date_awarded', now()->year)
                                                  ->whereMonth('date_awarded', now()->month)
                                                  ->count(),
            'achievements_by_year' => Achievement::selectRaw('YEAR(date_awarded) as year, COUNT(*) as count')
                                               ->whereNotNull('date_awarded')
                                               ->groupBy('year')
                                               ->orderBy('year', 'desc')
                                               ->get(),
            'top_achievers' => Achievement::selectRaw('employee_id, COUNT(*) as achievements_count')
                                        ->with('employee:id,first_name,last_name')
                                        ->groupBy('employee_id')
                                        ->orderBy('achievements_count', 'desc')
                                        ->limit(10)
                                        ->get(),
            'recent_achievements' => Achievement::with('employee:id,first_name,last_name')
                                              ->orderBy('date_awarded', 'desc')
                                              ->limit(5)
                                              ->get(),
        ];
    }
}
