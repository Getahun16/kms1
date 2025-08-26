<?php

namespace App\Actions\Achievement;

use App\Models\Achievement;

class DeleteAchievementAction
{
    public function execute(Achievement $achievement): bool
    {
        return $achievement->delete();
    }
}
