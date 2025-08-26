<?php

namespace App\Actions\Experience;

use App\Models\Experience;

class DeleteExperienceAction
{
    public function execute(Experience $experience): bool
    {
        return $experience->delete();
    }
}
