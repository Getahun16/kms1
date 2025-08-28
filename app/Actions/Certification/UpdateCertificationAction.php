<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class UpdateCertificationAction
{
    public function execute(string $id, array $data)
    {
        $certification = Certification::find($id);
        if (!$certification) {
            return ['success' => false, 'message' => 'Certification not found.'];
        }
        $certification->update($data);
        return ['success' => true, 'certification' => $certification, 'message' => 'Certification updated successfully.'];
    }
}
