<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grade' => ['nullable', 'string', 'max:5'],
            'status' => ['sometimes', 'in:enrolled,completed,dropped'],
        ];
    }
}
