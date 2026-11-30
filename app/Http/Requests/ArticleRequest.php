<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('article') ? (is_object($this->route('article')) ? $this->route('article')->id : $this->route('article')) : null;

        return [
            'title.en' => ['required', 'string', 'max:255'],
            'title.id' => ['nullable', 'string', 'max:255'],
            'title.pt' => ['nullable', 'string', 'max:255'],
            'title.tet' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('articles', 'slug')->ignore($id)],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'category' => ['nullable', 'array'],
            'excerpt.en' => ['required', 'string'],
            'excerpt.id' => ['nullable', 'string'],
            'excerpt.pt' => ['nullable', 'string'],
            'excerpt.tet' => ['nullable', 'string'],
            'content.en' => ['required', 'string'],
            'content.id' => ['nullable', 'string'],
            'content.pt' => ['nullable', 'string'],
            'content.tet' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'string', 'max:1000'],
            'author_name' => ['required', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
