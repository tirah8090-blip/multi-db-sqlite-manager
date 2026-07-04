<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['sometimes', 'required', 'string', 'max:20', 'unique:courses,course_id,' . $this->route('course') . ',id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'credits' => ['sometimes', 'required', 'integer', 'min:1', 'max:6'],
            'program_study_id' => ['sometimes', 'required', 'exists:program_studies,id'],
            'dosen_id' => ['sometimes', 'required', 'exists:dosens,id'],
        ];
    }
}
