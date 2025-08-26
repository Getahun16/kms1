<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class CreateCertificationAction
{
    public function execute(array $data): Certification
    {
        $certification = Certification::create($data);
        
        $certification->load('employee');
        
        return $certification;
    }
}
