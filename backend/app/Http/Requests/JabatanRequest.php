<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JabatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_eselon'  => 'nullable|string|max:255',
            'nama_jabatan' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_eselon.required'  => 'Kode eselon harus diisi.',
            'kode_eselon.string'    => 'Kode eselon harus diisi dengan kata.',
            'kode_eselon.max'       => 'Kode eselon harus diisi maksimal 255.',
            'nama_jabatan.required' => 'Nama jabatan harus diisi.',
            'nama_jabatan.string'   => 'Nama jabatan harus diisi dengan kata.',
            'nama_jabatan.max'      => 'Nama jabatan harus diisi maksimal 255.',
        ];
    }
}
