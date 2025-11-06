<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'designation' => 'required|string|max:255',

            // Experiences
            'company' => 'array',
            'company.*' => 'nullable|string|max:255',
            'position' => 'array',
            'position.*' => 'nullable|string|max:255',
            'city' => 'array',
            'city.*' => 'nullable|string|max:255',
            'exp_description' => 'array',
            'exp_description.*' => 'nullable|string',
            'experience_from' => 'array',
            'experience_from.*' => 'nullable',
            'experience_to' => 'array',
            'experience_to.*' => 'nullable',
            'experience_current' => 'array',
            'experience_current.*' => 'nullable|boolean',

            // Educations
            'school' => 'array',
            'school.*' => 'nullable|string|max:255',
            'degree' => 'array',
            'degree.*' => 'nullable|string|max:255',
            'field' => 'array',
            'field.*' => 'nullable|string|max:255',
            'edu_from' => 'array',
            'edu_from.*' => 'nullable',
            'edu_to' => 'array',
            'edu_to.*' => 'nullable',

            // Documents
            'document_names' => 'array',
            'document_names.*' => 'nullable|string|max:255',
            'documents_path' => 'array',
            'documents_path.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:4096',
        ];
    }
}
