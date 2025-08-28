<?php

namespace App\Actions\Endorsement;

use App\Models\Endorsement;

class CreateEndorsementAction
{
    public function execute(array $data)
    {
        $endorsement = Endorsement::create($data);
        return [
            'success' => (bool)$endorsement,
            'endorsement' => $endorsement,
            'message' => $endorsement ? 'Endorsement created successfully.' : 'Failed to create endorsement.',
        ];
    }
}
