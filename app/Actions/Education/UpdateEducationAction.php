<?php

namespace App\Actions\Education;

use App\Models\Education;

class UpdateEducationAction
{
    public function execute(string $id, array $data)
    {
        $education = Education::find($id);
        if (!$education) {
            return ['success' => false, 'message' => 'Education not found.'];
        }
        $education->update($data);
        return ['success' => true, 'education' => $education, 'message' => 'Education updated successfully.'];
    }
}
