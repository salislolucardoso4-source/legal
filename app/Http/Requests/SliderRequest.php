<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SliderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title.en' => ['required', 'string', 'max:255'],
            'title.id' => ['nullable', 'string', 'max:255'],
            'title.pt' => ['nullable', 'string', 'max:255'],
            'title.tet' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'array'],
            'description' => ['nullable', 'array'],
            'badge_text' => ['nullable', 'array'],
            'bg_image' => ['nullable', 'string', 'max:1000'],
            'cta_button_text' => ['nullable', 'array'],
            'cta_button_url' => ['nullable', 'string', 'max:500'],
            'secondary_button_text' => ['nullable', 'array'],
            'secondary_button_url' => ['nullable', 'string', 'max:500'],
            'layer_alignment' => ['required', 'in:left,center,right'],
            'layer_animation' => ['required', 'in:fade-up,slide-left,zoom-in'],
            'sort_order' => ['required', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
