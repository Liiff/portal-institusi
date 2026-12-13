<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('facility');

        return $this->isMethod('post')
            ? $this->user()?->can('create', Facility::class)
            : $this->user()?->can('update', $model instanceof Facility ? $model : Facility::class);
    }

    public function rules(): array
    {
        $model = $this->route('facility');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('facilities', 'name')->ignore($model instanceof Facility ? $model->id : null)],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,png,webp', 'max:2048'],
        ];
    }
}
