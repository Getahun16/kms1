<?php

namespace App\Actions\Experience;

use App\Models\Experience;

class CreateExperienceAction
{
    public function execute(array $data): Experience
    {
        $experience = Experience::create($data);
        
        $experience->load('employee');
        
        return $experience;
    }
}
