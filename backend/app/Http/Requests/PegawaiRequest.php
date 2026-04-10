<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PegawaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('pegawai');
        \Log::info('[PegawaiRequest@rules] method: ' . $this->method() . ' | route id: ' . $id);
        \Log::info('[PegawaiRequest@rules] input:', $this->all());

        $nipRule = [
            'nullable',
            Rule::unique('pegawais', 'nip')->ignore($id)->whereNotNull('nip'),
        ];

        return [
            'nip'          => $nipRule,
            'golongan_id'  => 'required',
            'jabatan_id'   => 'nullable',
            'unit_kerja_id'=> 'nullable',
            'nama_lengkap' => 'nullable',
            'tempat_lahir' => 'nullable',
            'alamat'       => 'nullable',
            'tanggal_lahir'=> 'required',
            'jenkel'       => 'required',
            'agama'        => 'required',
            'no_hp'        => 'nullable',
            'npwp'         => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'nip.required'          => 'NIP harus diisi.',
            'golongan_id.required'  => 'Golongan harus diisi.',
            'jabatan_id.required'   => 'Jabatan harus diisi.',
            'unit_kerja_id.required'=> 'Unit kerja harus diisi.',
            'nama_lengkap.required' => 'Nama harus diisi.',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'alamat.required'       => 'Alamat harus diisi.',
            'tanggal_lahir.required'=> 'Tanggal lahir harus diisi.',
            'jenkel.required'       => 'Jenis kelamin harus diisi.',
            'agama.required'        => 'Agama harus diisi.',
            'no_hp.required'        => 'No HP harus diisi.',
            'npwp.required'         => 'NPWP harus diisi.',
        ];
    }
}
