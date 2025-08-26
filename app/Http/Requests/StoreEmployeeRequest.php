<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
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
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email',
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
