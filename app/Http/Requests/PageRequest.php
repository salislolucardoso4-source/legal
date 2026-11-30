<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pageId = $this->route('page') ? (is_object($this->route('page')) ? $this->route('page')->id : $this->route('page')) : null;

        return [
            'title.en' => ['required', 'string', 'max:255'],
            'title.id' => ['nullable', 'string', 'max:255'],
            'title.pt' => ['nullable', 'string', 'max:255'],
            'title.tet' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($pageId)],
            'excerpt' => ['nullable', 'array'],
            'content.en' => ['required', 'string'],
            'content.id' => ['nullable', 'string'],
            'content.pt' => ['nullable', 'string'],
            'content.tet' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'array'],
            'meta_description' => ['nullable', 'array'],
            'meta_keywords' => ['nullable', 'array'],
            'banner_image' => ['nullable', 'string', 'max:1000'],
            'template' => ['nullable', 'string', 'max:50'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
