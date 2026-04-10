<?php
namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatan = [
            ['kode_eselon' => 'I',  'nama_jabatan' => 'Kepala Sekretariat Utama'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Penyusun Laporan Keuangan'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Surveyor Pemetaan Pertama'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Analis Data Survei dan Pemetaan'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Perancang Per-UU-an Utama'],
            ['kode_eselon' => 'II', 'nama_jabatan' => 'Kepala Biro Perencanaan, Kepegawaian dan Hukum'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Widyaiswara Utama'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Analis Kepegawaian Madya'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Kepala Sub Bidang Kerjasama dan Pelayanan Riset'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Analis Hukum'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Peneliti Pertama'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Surveyor Pemetaan Muda'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Analis Jabatan'],
            ['kode_eselon' => null, 'nama_jabatan' => 'Kepala Subbag Kepegawaian'],
        ];
        foreach ($jabatan as $item) {
            Jabatan::create($item);
        }
    }
}