<?php

namespace App\Actions\Achievement;

use App\Models\Achievement;

class UpdateAchievementAction
{
    public function execute(Achievement $achievement, array $data): Achievement
    {
        $achievement->update($data);
        
        $achievement->load('employee');
        
        return $achievement;
    }
}
