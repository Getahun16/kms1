<?php

namespace App\Actions\Education;

use App\Models\Education;

class GetEducationStatsAction
{
    public function execute(): array
    {
        return [
            'total_education_records' => Education::count(),
            'education_by_level' => $this->getEducationByLevel(),
            'top_institutions' => Education::selectRaw('institution, COUNT(*) as count')
                                         ->whereNotNull('institution')
                                         ->groupBy('institution')
                                         ->orderBy('count', 'desc')
                                         ->limit(10)
                                         ->get(),
            'graduation_years' => Education::selectRaw('graduation_year, COUNT(*) as count')
                                          ->whereNotNull('graduation_year')
                                          ->groupBy('graduation_year')
                                          ->orderBy('graduation_year', 'desc')
                                          ->get(),
            'recent_graduates' => Education::whereBetween('graduation_year', [date('Y') - 2, date('Y')])
                                          ->count(),
            'fields_of_study' => Education::selectRaw('field_of_study, COUNT(*) as count')
                                         ->whereNotNull('field_of_study')
                                         ->groupBy('field_of_study')
                                         ->orderBy('count', 'desc')
                                         ->limit(10)
                                         ->get(),
        ];
    }

    private function getEducationByLevel(): array
    {
        $educationRecords = Education::all();
        $levels = [
            'Doctorate' => 0,
            'Masters' => 0,
            'Bachelors' => 0,
            'Associate/Diploma' => 0,
            'Certificate' => 0,
            'Other' => 0,
        ];

        foreach ($educationRecords as $education) {
            $degree = strtolower($education->degree);
            
            if (str_contains($degree, 'phd') || str_contains($degree, 'doctorate')) {
                $levels['Doctorate']++;
            } elseif (str_contains($degree, 'master') || str_contains($degree, 'msc') || str_contains($degree, 'mba')) {
                $levels['Masters']++;
            } elseif (str_contains($degree, 'bachelor') || str_contains($degree, 'bsc') || str_contains($degree, 'ba')) {
                $levels['Bachelors']++;
            } elseif (str_contains($degree, 'associate') || str_contains($degree, 'diploma')) {
                $levels['Associate/Diploma']++;
            } elseif (str_contains($degree, 'certificate')) {
                $levels['Certificate']++;
            } else {
                $levels['Other']++;
            }
        }

        return $levels;
    }
}
