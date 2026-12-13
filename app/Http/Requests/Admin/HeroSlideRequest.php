<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('hero_slide');

        return $this->isMethod('post')
            ? $this->user()?->can('create', HeroSlide::class)
            : $this->user()?->can('update', $model instanceof HeroSlide ? $model : HeroSlide::class);
    }

    public function rules(): array
    {
        $model = $this->route('hero_slide');

        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('hero_slides', 'title')->ignore($model instanceof HeroSlide ? $model->id : null)],
            'description' => ['required', 'string'],
            'badge' => ['nullable', 'string', 'max:100'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }
}
