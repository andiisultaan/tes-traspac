<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PegawaiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'nip'          => $this->nip,
            'golongan'     => $this->golongan,
            'jabatan'      => $this->jabatan,
            'unitKerja'    => $this->unitKerja,
            'nama_lengkap' => $this->nama_lengkap,
            'tempat_lahir' => $this->tempat_lahir,
            'alamat'       => $this->alamat,
            'tanggal_lahir'=> $this->tanggal_lahir,
            'jenkel'       => $this->jenkel,
            'agama'        => $this->agama,
            'no_hp'        => $this->no_hp,
            'npwp'         => $this->npwp,
            'foto'         => $this->foto,
        ];
    }
}
