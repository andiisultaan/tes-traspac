<?php
namespace Database\Seeders;

use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['nama_unit' => 'Sekretariat',   'tempat_kerja' => 'Jakarta'],
            ['nama_unit' => 'Kepala Bagian', 'tempat_kerja' => 'Jakarta'],
            ['nama_unit' => 'Kepala Divisi', 'tempat_kerja' => 'Bandung'],
            ['nama_unit' => 'Kepala Gudang', 'tempat_kerja' => 'Surabaya'],
            ['nama_unit' => 'IT',            'tempat_kerja' => 'Jakarta'],
        ];
        foreach ($units as $unit) {
            UnitKerja::create($unit);
        }
    }
}