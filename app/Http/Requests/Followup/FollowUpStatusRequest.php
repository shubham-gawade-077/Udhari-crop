<?php
namespace App\Http\Requests\Followup;

use Illuminate\Foundation\Http\FormRequest;

class FollowUpStatusRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('followup_statuses');
        return [
            'name' => 'required|string|max:255|unique:followup_statuses,name' . ($id ? ',' . $id : ''),
        ];
    }
}
