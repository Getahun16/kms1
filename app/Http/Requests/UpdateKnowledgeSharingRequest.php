<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKnowledgeSharingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id' => 'sometimes|required|exists:employees,id',
            'document_title' => 'sometimes|required|string|max:255',
            'document_type' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:500',
            'date_shared' => 'nullable|date|before_or_equal:today',
        ];
    }

    public function messages(): array
    {
        return [
            'date_shared.before_or_equal' => 'Shared date cannot be in the future.',
            'link.url' => 'The link must be a valid URL.',
        ];
    }
}
