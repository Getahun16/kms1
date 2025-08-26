<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class UpdateCertificationAction
{
    public function execute(Certification $certification, array $data): Certification
    {
        $certification->update($data);
        
        $certification->load('employee');
        
        return $certification;
    }
}
