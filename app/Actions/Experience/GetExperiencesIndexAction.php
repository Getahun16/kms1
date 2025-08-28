<?php

namespace App\Actions\Experience;

use App\Models\Experience;

class GetExperiencesIndexAction
{
    public function getIndexData($request)
    {
        $experiences = Experience::query();

        if ($search = $request->input('search')) {
            $experiences->where('title', 'like', "%{$search}%");
        }

        $result = $experiences->get();

        return [
            'success' => true,
            'experiences' => $result,
        ];
    }
}
