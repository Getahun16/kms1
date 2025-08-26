<?php

namespace App\Actions\Experience;

use App\Models\Experience;

class UpdateExperienceAction
{
    public function execute(Experience $experience, array $data): Experience
    {
        $experience->update($data);
        
        $experience->load('employee');
        
        return $experience;
    }
}
