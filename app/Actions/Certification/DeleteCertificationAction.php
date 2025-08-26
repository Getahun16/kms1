<?php

namespace App\Actions\Certification;

use App\Models\Certification;

class DeleteCertificationAction
{
    public function execute(Certification $certification): bool
    {
        return $certification->delete();
    }
}
