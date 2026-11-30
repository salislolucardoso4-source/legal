<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'exists:menus,id'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.id' => ['nullable', 'string', 'max:255'],
            'title.pt' => ['nullable', 'string', 'max:255'],
            'title.tet' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:page,custom'],
            'page_id' => ['nullable', 'required_if:type,page', 'exists:pages,id'],
            'custom_url' => ['nullable', 'required_if:type,custom', 'string', 'max:500'],
            'location' => ['required', 'in:header,footer'],
            'target' => ['required', 'in:_self,_blank'],
            'sort_order' => ['required', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
