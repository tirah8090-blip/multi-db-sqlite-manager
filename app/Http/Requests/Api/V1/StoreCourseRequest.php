<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'string', 'max:20', 'unique:courses,course_id'],
            'name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:1', 'max:6'],
            'program_study_id' => ['required', 'exists:program_studies,id'],
            'dosen_id' => ['required', 'exists:dosens,id'],
        ];
    }
}
