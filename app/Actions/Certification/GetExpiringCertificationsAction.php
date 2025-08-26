<?php

namespace App\Actions\Certification;

use App\Models\Certification;
use Illuminate\Database\Eloquent\Collection;

class GetExpiringCertificationsAction
{
    public function execute(int $days = 30): Collection
    {
        return Certification::where('expiry_date', '>', now())
                           ->where('expiry_date', '<=', now()->addDays($days))
                           ->with('employee')
                           ->orderBy('expiry_date', 'asc')
                           ->get();
    }
}
