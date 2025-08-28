<?php

namespace App\Actions\Education;

use App\Models\Education;

class ShowEducationAction
{
    public function execute(string $id)
    {
        $education = Education::find($id);
        if (!$education) {
            return ['success' => false, 'message' => 'Education not found.'];
        }
        return ['success' => true, 'education' => $education];
    }
}
