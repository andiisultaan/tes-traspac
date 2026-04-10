<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GolonganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('golongan');

        return [
            'kode_golongan' => [
                'required', 'string', 'max:255',
                Rule::unique('golongans', 'kode_golongan')->ignore($id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_golongan.required' => 'Kode golongan harus diisi.',
            'kode_golongan.string'   => 'Kode golongan harus diisi dengan kata.',
            'kode_golongan.max'      => 'Kode golongan harus diisi maksimal 255.',
            'kode_golongan.unique'   => 'Kode golongan sudah tersedia.',
        ];
    }
}
