<?php

namespace App\Actions\Experience;

use App\Models\Experience;

class CreateExperienceAction
{
    public function execute(array $data)
    {
        $experience = Experience::create($data);
        return [
            'success' => (bool)$experience,
            'experience' => $experience,
            'message' => $experience ? 'Experience created successfully.' : 'Failed to create experience.',
        ];
    }
}
