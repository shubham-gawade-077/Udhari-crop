<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_type' => 'required|in:business,individual',
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,NULL,id,roleType,3',
            'password' => 'required|string|min:6|confirmed',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|digits_between:10,15',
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
            'business_type' => 'nullable|string|max:50',
        ];
    }
}
