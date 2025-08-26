<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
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
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'position' => 'sometimes|required|string|max:255',
            'department' => 'nullable|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('employees')->ignore($this->employee->id)
            ],
            'phone' => 'nullable|string|max:20',
            'internal_extension' => 'nullable|string|max:10',
            'profile_picture' => 'nullable|string|max:500',
            'date_joined' => 'nullable|date',
            'linkedin' => 'nullable|url|max:500',
            'facebook' => 'nullable|url|max:500',
            'twitter' => 'nullable|url|max:500',
            'github' => 'nullable|url|max:500',
            'personal_website' => 'nullable|url|max:500',
            'languages' => 'nullable|string|max:500',
            'mentoring_interest' => 'nullable|string',
            'availability_for_sharing' => 'boolean'
        ];
    }
}
