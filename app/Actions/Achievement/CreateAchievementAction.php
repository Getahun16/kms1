<?php

namespace App\Actions\Achievement;

use App\Models\Achievement;

class CreateAchievementAction
{
    public function execute(array $data): Achievement
    {
        $achievement = Achievement::create($data);
        
        $achievement->load('employee');
        
        return $achievement;
    }
}
