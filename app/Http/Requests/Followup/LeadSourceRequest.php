<?php
namespace App\Http\Requests\Followup;

use Illuminate\Foundation\Http\FormRequest;

class LeadSourceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('lead_source');
        return [
            'name' => 'required|string|max:255|unique:lead_sources,name' . ($id ? ',' . $id : ''),
        ];
    }
}
