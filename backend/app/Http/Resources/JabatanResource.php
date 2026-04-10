<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JabatanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'kode_eselon' => $this->kode_eselon,
            'nama_jabatan'=> $this->nama_jabatan,
        ];
    }
}
