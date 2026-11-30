<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'title_prefix' => ['nullable', 'string', 'max:50'],
            'title_suffix' => ['nullable', 'string', 'max:50'],
            'role.en' => ['required', 'string', 'max:255'],
            'role.id' => ['nullable', 'string', 'max:255'],
            'role.pt' => ['nullable', 'string', 'max:255'],
            'role.tet' => ['nullable', 'string', 'max:255'],
            'bio.en' => ['required', 'string'],
            'bio.id' => ['nullable', 'string'],
            'bio.pt' => ['nullable', 'string'],
            'bio.tet' => ['nullable', 'string'],
            'specialization' => ['nullable', 'array'],
            'photo' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'linkedin_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
