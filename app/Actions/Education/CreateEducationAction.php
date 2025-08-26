<?php

namespace App\Actions\Education;

use App\Models\Education;

class CreateEducationAction
{
    public function execute(array $data): Education
    {
        $education = Education::create($data);
        
        $education->load('employee');
        
        return $education;
    }
}
