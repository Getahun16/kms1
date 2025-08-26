<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificationResource extends JsonResource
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
            'certification_name' => $this->certification_name,
            'issuing_organization' => $this->issuing_organization,
            'issue_date' => $this->issue_date,
            'expiry_date' => $this->expiry_date,
            'credential_id' => $this->credential_id,
            'formatted_issue_date' => $this->issue_date ? \Carbon\Carbon::parse($this->issue_date)->format('M d, Y') : null,
            'formatted_expiry_date' => $this->expiry_date ? \Carbon\Carbon::parse($this->expiry_date)->format('M d, Y') : null,
            'status' => $this->getCertificationStatus(),
            'days_until_expiry' => $this->getDaysUntilExpiry(),
            'is_expired' => $this->isExpired(),
            'is_expiring_soon' => $this->isExpiringSoon(),
            'validity_period' => $this->getValidityPeriod(),
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function getCertificationStatus(): string
    {
        if (!$this->expiry_date) {
            return 'No Expiry';
        }

        $expiryDate = \Carbon\Carbon::parse($this->expiry_date);
        $now = \Carbon\Carbon::now();

        if ($expiryDate->isPast()) {
            return 'Expired';
        } elseif ($expiryDate->diffInDays($now) <= 30) {
            return 'Expiring Soon';
        } else {
            return 'Valid';
        }
    }

    private function getDaysUntilExpiry(): ?int
    {
        if (!$this->expiry_date) {
            return null;
        }

        $expiryDate = \Carbon\Carbon::parse($this->expiry_date);
        $now = \Carbon\Carbon::now();

        return $expiryDate->isPast() ? 0 : $now->diffInDays($expiryDate);
    }

    private function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return \Carbon\Carbon::parse($this->expiry_date)->isPast();
    }

    private function isExpiringSoon(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        $expiryDate = \Carbon\Carbon::parse($this->expiry_date);
        return !$expiryDate->isPast() && $expiryDate->diffInDays(now()) <= 30;
    }

    private function getValidityPeriod(): ?string
    {
        if (!$this->issue_date || !$this->expiry_date) {
            return null;
        }

        $issueDate = \Carbon\Carbon::parse($this->issue_date);
        $expiryDate = \Carbon\Carbon::parse($this->expiry_date);
        
        $years = $issueDate->diffInYears($expiryDate);
        $months = $issueDate->copy()->addYears($years)->diffInMonths($expiryDate);
        
        if ($years > 0 && $months > 0) {
            return "{$years} year(s) {$months} month(s)";
        } elseif ($years > 0) {
            return "{$years} year(s)";
        } elseif ($months > 0) {
            return "{$months} month(s)";
        } else {
            return "Less than a month";
        }
    }
}
