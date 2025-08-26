<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EndorsementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->employee_id,
            'skill_id' => $this->skill_id,
            'endorsed_by' => $this->endorsed_by,
            'endorsement_date' => $this->endorsement_date,
            'formatted_date' => $this->endorsement_date ? \Carbon\Carbon::parse($this->endorsement_date)->format('M d, Y') : null,
            'time_since_endorsement' => $this->getTimeSinceEndorsement(),
            'endorsement_year' => $this->endorsement_date ? \Carbon\Carbon::parse($this->endorsement_date)->year : null,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'endorser' => new EmployeeResource($this->whenLoaded('endorsedBy')),
            'skill' => new SkillResource($this->whenLoaded('skill')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function getTimeSinceEndorsement(): ?string
    {
        if (!$this->endorsement_date) {
            return null;
        }

        $endorsementDate = \Carbon\Carbon::parse($this->endorsement_date);
        $now = \Carbon\Carbon::now();
        
        if ($endorsementDate->isFuture()) {
            return 'Future endorsement';
        }

        $diffInDays = $endorsementDate->diffInDays($now);
        
        if ($diffInDays === 0) {
            return 'Today';
        } elseif ($diffInDays === 1) {
            return '1 day ago';
        } elseif ($diffInDays < 30) {
            return "{$diffInDays} days ago";
        } elseif ($diffInDays < 365) {
            $months = $endorsementDate->diffInMonths($now);
            return $months === 1 ? '1 month ago' : "{$months} months ago";
        } else {
            $years = $endorsementDate->diffInYears($now);
            return $years === 1 ? '1 year ago' : "{$years} years ago";
        }
    }
}
