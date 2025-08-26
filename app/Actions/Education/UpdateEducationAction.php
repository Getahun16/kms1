<?php

namespace App\Actions\Education;

use App\Models\Education;

class UpdateEducationAction
{
    public function execute(Education $education, array $data): Education
    {
        $education->update($data);
        
        $education->load('employee');
        
        return $education;
    }
}
