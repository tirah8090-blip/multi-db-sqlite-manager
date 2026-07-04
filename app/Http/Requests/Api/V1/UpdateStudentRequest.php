<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['sometimes', 'required', 'string', 'max:20', 'unique:students,student_id,' . $this->route('student') . ',id'],
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:students,email,' . $this->route('student') . ',id'],
            'gender' => ['sometimes', 'required', 'in:male,female'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'program_study_id' => ['sometimes', 'required', 'exists:program_studies,id'],
            'academic_year_id' => ['sometimes', 'required', 'exists:academic_years,id'],
        ];
    }
}
