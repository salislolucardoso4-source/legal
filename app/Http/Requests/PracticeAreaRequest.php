<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PracticeAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('practice_area') ? (is_object($this->route('practice_area')) ? $this->route('practice_area')->id : $this->route('practice_area')) : null;

        return [
            'title.en' => ['required', 'string', 'max:255'],
            'title.id' => ['nullable', 'string', 'max:255'],
            'title.pt' => ['nullable', 'string', 'max:255'],
            'title.tet' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('practice_areas', 'slug')->ignore($id)],
            'category' => ['nullable', 'array'],
            'icon' => ['required', 'string', 'max:100'],
            'featured_image' => ['nullable', 'string', 'max:1000'],
            'excerpt.en' => ['required', 'string'],
            'excerpt.id' => ['nullable', 'string'],
            'excerpt.pt' => ['nullable', 'string'],
            'excerpt.tet' => ['nullable', 'string'],
            'content.en' => ['required', 'string'],
            'content.id' => ['nullable', 'string'],
            'content.pt' => ['nullable', 'string'],
            'content.tet' => ['nullable', 'string'],
            'key_features' => ['nullable', 'array'],
            'sort_order' => ['required', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
