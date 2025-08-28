<?php

namespace App\Actions\Education;

use App\Models\Education;

class GetEducationIndexAction
{
    public function getIndexData($request)
    {
        $education = Education::query();

        if ($search = $request->input('search')) {
            $education->where('degree', 'like', "%{$search}%");
        }

        $result = $education->get();

        return [
            'success' => true,
            'education' => $result,
        ];
    }
}
