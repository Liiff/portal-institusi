<?php

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('testimonial');

        return $this->isMethod('post')
            ? $this->user()?->can('create', Testimonial::class)
            : $this->user()?->can('update', $model instanceof Testimonial ? $model : Testimonial::class);
    }

    public function rules(): array
    {
        return [
            'quote' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
