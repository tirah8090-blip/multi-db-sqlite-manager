<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dosen_id' => ['sometimes', 'required', 'string', 'max:20', 'unique:dosens,dosen_id,' . $this->route('dosen') . ',id'],
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:dosens,email,' . $this->route('dosen') . ',id'],
            'nidn' => ['sometimes', 'required', 'string', 'max:20', 'unique:dosens,nidn,' . $this->route('dosen') . ',id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ];
    }
}
