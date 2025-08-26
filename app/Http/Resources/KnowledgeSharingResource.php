<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KnowledgeSharingResource extends JsonResource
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
            'document_title' => $this->document_title,
            'document_type' => $this->document_type,
            'link' => $this->link,
            'date_shared' => $this->date_shared,
            'formatted_date' => $this->date_shared ? \Carbon\Carbon::parse($this->date_shared)->format('M d, Y') : null,
            'time_since_shared' => $this->getTimeSinceShared(),
            'document_category' => $this->getDocumentCategory(),
            'has_link' => !empty($this->link),
            'sharing_year' => $this->date_shared ? \Carbon\Carbon::parse($this->date_shared)->year : null,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function getTimeSinceShared(): ?string
    {
        if (!$this->date_shared) {
            return null;
        }

        $sharedDate = \Carbon\Carbon::parse($this->date_shared);
        $now = \Carbon\Carbon::now();
        
        if ($sharedDate->isFuture()) {
            return 'Future sharing';
        }

        $diffInDays = $sharedDate->diffInDays($now);
        
        if ($diffInDays === 0) {
            return 'Today';
        } elseif ($diffInDays === 1) {
            return '1 day ago';
        } elseif ($diffInDays < 30) {
            return "{$diffInDays} days ago";
        } elseif ($diffInDays < 365) {
            $months = $sharedDate->diffInMonths($now);
            return $months === 1 ? '1 month ago' : "{$months} months ago";
        } else {
            $years = $sharedDate->diffInYears($now);
            return $years === 1 ? '1 year ago' : "{$years} years ago";
        }
    }

    private function getDocumentCategory(): string
    {
        if (!$this->document_type) {
            return 'General';
        }

        $type = strtolower($this->document_type);
        
        if (str_contains($type, 'tutorial') || str_contains($type, 'guide')) {
            return 'Tutorial/Guide';
        } elseif (str_contains($type, 'presentation') || str_contains($type, 'slide')) {
            return 'Presentation';
        } elseif (str_contains($type, 'document') || str_contains($type, 'doc')) {
            return 'Documentation';
        } elseif (str_contains($type, 'video') || str_contains($type, 'recording')) {
            return 'Video/Recording';
        } elseif (str_contains($type, 'article') || str_contains($type, 'blog')) {
            return 'Article/Blog';
        } elseif (str_contains($type, 'code') || str_contains($type, 'script')) {
            return 'Code/Script';
        } else {
            return 'Other';
        }
    }
}
