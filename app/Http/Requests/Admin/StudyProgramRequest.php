<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        $model = $this->route('study_program');

        return $this->isMethod('post')
            ? $this->user()?->can('create', StudyProgram::class)
            : $this->user()?->can('update', $model instanceof StudyProgram ? $model : StudyProgram::class);
    }

    public function rules(): array
    {
        $model = $this->route('study_program');

        return [
            'department' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255', Rule::unique('study_programs', 'name')->ignore($model instanceof StudyProgram ? $model->id : null)],
            'level' => ['required', 'string', 'max:20'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
