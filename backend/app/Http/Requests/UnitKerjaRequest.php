<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnitKerjaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_unit'    => 'required|string|max:255',
            'tempat_kerja' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_unit.required'    => 'Nama Unit harus diisi.',
            'nama_unit.string'      => 'Nama Unit harus diisi dengan kata.',
            'nama_unit.max'         => 'Nama Unit harus diisi maksimal 255.',
            'tempat_kerja.required' => 'Tempat kerja harus diisi.',
            'tempat_kerja.string'   => 'Tempat kerja harus diisi dengan kata.',
            'tempat_kerja.max'      => 'Tempat kerja harus diisi maksimal 255.',
        ];
    }
}
