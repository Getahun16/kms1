<?php

namespace App\Actions\Certification;

class StoreCertificationAction
{
    public function execute(array $data)
    {
        $action = new CreateCertificationAction();
        return $action->execute($data);
    }
}
