<?php
namespace App\Http\Requests\Followup;

use Illuminate\Foundation\Http\FormRequest;

class FollowUpHistoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'notes' => 'required|string|max:1000',
            'staff_id' => 'required|exists:users,id',
            'type_id' => 'required|exists:followup_types,id',
            'status_id' => 'required|exists:followup_statuses,id',
            'lead_id' => 'required|exists:leads,id',
            'next_followup_date' => 'nullable|date|after_or_equal:today',
            'demo_start_date' => 'nullable|date|after_or_equal:today',
            'demo_end_date' => 'nullable|date|after_or_equal:demo_start_date',
            'tag' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|max:2048',
        ];
    }
}
