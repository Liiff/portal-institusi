<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('site_link');

        return $this->isMethod('post')
            ? $this->user()?->can('create', SiteLink::class)
            : $this->user()?->can('update', $model instanceof SiteLink ? $model : SiteLink::class);
    }

    public function rules(): array
    {
        $model = $this->route('site_link');

        return [
            'label' => ['required', 'string', 'max:255', Rule::unique('site_links', 'label')->ignore($model instanceof SiteLink ? $model->id : null)],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
