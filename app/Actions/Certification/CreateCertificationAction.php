<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class CreateCertificationAction
{
    public function execute(array $data)
    {
        $certification = Certification::create($data);
        return [
            'success' => (bool)$certification,
            'certification' => $certification,
            'message' => $certification ? 'Certification created successfully.' : 'Failed to create certification.',
        ];
    }
}
