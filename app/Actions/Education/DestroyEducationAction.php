<?php

namespace App\Actions\Education;

use App\Models\Education;

class DestroyEducationAction
{
    public function execute(string $id)
    {
        $education = Education::find($id);
        if (!$education) {
            return ['success' => false, 'message' => 'Education not found.'];
        }
        $education->delete();
        return ['success' => true, 'message' => 'Education deleted successfully.'];
    }
}
