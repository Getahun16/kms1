<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;

class GetEndorsementsIndexAction
{
    public function getIndexData($request)
    {
        $endorsements = Endorsement::query();

        if ($search = $request->input('search')) {
            $endorsements->where('title', 'like', "%{$search}%");
        }

        $result = $endorsements->get();

        return [
            'success' => true,
            'endorsements' => $result,
        ];
    }
}
