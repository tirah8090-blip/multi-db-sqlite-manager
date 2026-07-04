<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'in:Ganjil,Genap'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
