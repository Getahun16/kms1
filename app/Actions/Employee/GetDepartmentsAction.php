<?php

namespace App\Actions\Employee;

use App\Models\Employee;
use Illuminate\Support\Collection;

class GetDepartmentsAction
{
    public function execute(): Collection
    {
        return Employee::whereNotNull('department')
                      ->distinct()
                      ->pluck('department')
                      ->sort()
                      ->values();
    }
}
