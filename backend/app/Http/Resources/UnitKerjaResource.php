<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitKerjaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nama_unit'   => $this->nama_unit,
            'tempat_kerja'=> $this->tempat_kerja,
        ];
    }
}
