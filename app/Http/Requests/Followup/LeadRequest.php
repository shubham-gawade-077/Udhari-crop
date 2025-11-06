<?php 
namespace App\Http\Requests\Followup;

use Illuminate\Foundation\Http\FormRequest;

class LeadRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'mobile' => 'required|digits_between:10,15',
            'company' => 'nullable|string|max:255',
            'source_id' => 'required|integer',
            'referred_by' => 'nullable|string|max:255',
            'created_by_id' => 'nullable|integer',
            'notes' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'service_interest' => 'required|in:Yes,No',
            'alternative_number' => 'nullable|array',
            'alternative_number.*' => 'nullable|digits_between:10,15',
            'industry' => 'required|integer',
            'subindustry' => 'nullable|integer',
            'type' => 'nullable|string|max:50',
            'leadtype' => 'nullable|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Please enter the lead name.',
            'email.email' => 'Please enter a valid email address.',
            'mobile.digits_between' => 'Mobile number must be between 10 and 15 digits.',
            'company.string' => 'Company name must be a string.',
            'source_id.required' => 'Please select a source.',
            'source_id.integer' => 'Source must be a valid ID.',
            'referred_by.string' => 'Referred by must be a string.',
            'created_by_id.integer' => 'Created by must be a valid user.',
            'notes.string' => 'Notes must be a string.',
            'mobile.required' => 'Please enter a mobile number.',
            'mobile.digits_between' => 'Mobile number must be between 10 and 15 digits.',
            'location.string' => 'Location must be a string.',
            'location.max' => 'Location must not exceed 255 characters.',
            'service_interest.required' => 'Please select service interest.',
            'service_interest.in' => 'Service interest must be Yes or No.',
            'alternative_number.array' => 'Alternative numbers must be an array.',
            'alternative_number.*.digits_between' => 'Each alternative number must be between 10 and 15 digits.',
            'industry.required' => 'Please select an industry.',
            'industry.integer' => 'Industry must be a valid ID.',
            'subindustry.integer' => 'Subindustry must be a valid ID.',
            'type.string' => 'Type must be a string.',
            'type.max' => 'Type must not exceed 50 characters.',
            'leadtype.string' => 'Leadtype must be a string.',
            'leadtype.max' => 'Leadtype must not exceed 50 characters.',
        ];
    }
}
