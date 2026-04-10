<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'nip',
        'golongan_id',
        'jabatan_id',
        'unit_kerja_id',
        'nama_lengkap',
        'tempat_lahir',
        'alamat',
        'tanggal_lahir',
        'jenkel',
        'agama',
        'no_hp',
        'npwp',
        'foto',
    ];

    public function golongan(): BelongsTo
    {
        return $this->belongsTo(Golongan::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }
}
