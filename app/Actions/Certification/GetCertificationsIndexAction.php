<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class GetCertificationsIndexAction
{
    public function getIndexData($request)
    {
        $certifications = Certification::query();

        if ($search = $request->input('search')) {
            $certifications->where('title', 'like', "%{$search}%");
        }

        $result = $certifications->get();

        return [
            'success' => true,
            'certifications' => $result,
        ];
    }
}
