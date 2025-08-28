<?php

namespace App\Actions\Education;

use App\Models\Education;

class CreateEducationAction
{
    public function execute(array $data)
    {
        $education = Education::create($data);
        return [
            'success' => (bool)$education,
            'education' => $education,
            'message' => $education ? 'Education created successfully.' : 'Failed to create education.',
        ];
    }
}
