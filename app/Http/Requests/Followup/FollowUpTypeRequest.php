<?php
namespace App\Http\Requests\Followup;

use Illuminate\Foundation\Http\FormRequest;

class FollowUpTypeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('followup_types');
        return [
            'name' => 'required|string|max:255|unique:followup_types,name' . ($id ? ',' . $id : ''),
        ];
    }
}
