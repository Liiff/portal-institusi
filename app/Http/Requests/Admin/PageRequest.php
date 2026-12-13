<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('page');

        return $this->isMethod('post')
            ? $this->user()?->can('create', Page::class)
            : $this->user()?->can('update', $model instanceof Page ? $model : Page::class);
    }

    public function rules(): array
    {
        $model = $this->route('page');

        return [
            'key' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('pages', 'key')->ignore($model instanceof Page ? $model->id : null)],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }
}
