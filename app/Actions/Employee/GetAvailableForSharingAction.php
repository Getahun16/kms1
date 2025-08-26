<?php

namespace App\Actions\Employee;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

class GetAvailableForSharingAction
{
    public function execute(): Collection
    {
        return Employee::where('availability_for_sharing', true)
                      ->with(['skills'])
                      ->get();
    }
}
