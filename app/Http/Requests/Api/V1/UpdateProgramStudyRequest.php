<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramStudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['sometimes', 'required', 'string', 'max:20', 'unique:program_studies,code,' . $this->route('program_study') . ',id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
