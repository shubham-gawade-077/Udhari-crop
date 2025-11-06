<?php

namespace App\Http\Requests\SubCustomer;

use Illuminate\Foundation\Http\FormRequest;

class SubCustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:subcustomers,email',
            'mobile' => 'required|digits_between:10,15|unique:subcustomers,mobile',
            'address' => 'nullable|string|max:500',
            'category' => 'required|string|max:50',
            'alternate_mobiles' => 'nullable|array',
            'alternate_mobiles.*' => 'digits_between:10,15',
            'contact_persons' => 'nullable|array',
            'contact_persons.*' => 'nullable|string|max:255',
            'contact_numbers' => 'nullable|array',
            'contact_numbers.*' => 'nullable|digits_between:10,15',
            'house_no' => 'nullable|string|max:100',
            'street' => 'nullable|string|max:100',
            'area' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:20',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'gst_number' => 'nullable|string|max:30',
            'pan_number' => 'nullable|string|max:20',
            'agency_id' => 'nullable|exists:agencies,id',
            'client_id' => 'nullable|exists:users,id',
        ];

        // If user is super admin (roleType === null), client_id is required
        if (auth()->user() && auth()->user()->roleType === null) {
            $rules['client_id'] = 'required|exists:users,id';
        }

        return $rules;
    }
}