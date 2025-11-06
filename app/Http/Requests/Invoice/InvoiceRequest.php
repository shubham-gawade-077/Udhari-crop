<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'invoice_number' => 'required|numeric|max:50|unique:invoice,invoice_number',
            'customer_id' => 'required|numeric|exists:users,id',
            'client_id' => 'required|numeric|exists:users,id',
            'invoice_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'received_amount' => 'nullable|numeric|min:0',
            'balance_due' => 'nullable|numeric|min:0',
            'payment_status' => 'required|string',
            'remarks' => 'nullable|string|max:500',
        ];

        // If user is super admin (roleType === null), client_id is required
        if (auth()->user() && auth()->user()->roleType === null) {
            $rules['client_id'] = 'required|exists:users,id';
            $rules['customer_id'] = 'required|exists:users,id';
        }

        return $rules;
    }
}
