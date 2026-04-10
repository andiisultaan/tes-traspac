<?php

namespace App\Http\Controllers;

use App\Http\Requests\PegawaiRequest;
use App\Http\Resources\PegawaiResource;
use App\Http\Resources\PagingResource;
use App\Models\Pegawai;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $q            = $request->q;
        $unit_kerja_id = $request->unit_kerja_id;

        $pegawais = Pegawai::where(function ($f) use ($q, $unit_kerja_id) {
            if ($q) {
                $f->where('nip', 'LIKE', '%' . $q . '%');
            }
            if ($unit_kerja_id) {
                $f->where('unit_kerja_id', $unit_kerja_id);
            }
        })->paginate(5);

        $data['records'] = PegawaiResource::collection($pegawais);
        $data['paging']  = new PagingResource($pegawais);

        return $this->success($data, 'data berhasil di ambil');
    }

    public function store(PegawaiRequest $request)
    {
        $pegawai                = new Pegawai;
        $pegawai->nip           = $request->nip;
        $pegawai->golongan_id   = $request->golongan_id;
        $pegawai->jabatan_id    = $request->jabatan_id;
        $pegawai->unit_kerja_id = $request->unit_kerja_id;
        $pegawai->nama_lengkap  = $request->nama_lengkap;
        $pegawai->tempat_lahir  = $request->tempat_lahir;
        $pegawai->alamat        = $request->alamat;
        $pegawai->tanggal_lahir = $request->tanggal_lahir;
        $pegawai->jenkel        = $request->jenkel;
        $pegawai->no_hp         = $request->no_hp;
        $pegawai->agama         = $request->agama;
        $pegawai->npwp          = $request->npwp;

        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $fileName = 'img-' . time() . $file->getClientOriginalName();
            $path     = $file->storeAs('uploads', $fileName, 'public');
            $url      = asset('storage/' . $path);
            $pegawai->foto = $url;
        }

        $pegawai->save();

        $data['record'] = new PegawaiResource($pegawai);

        return $this->success($data, 'Data Berhasil Disimpan');
    }

    public function show(string $id)
    {
        $pegawai        = Pegawai::findOrFail($id);
        $data['record'] = new PegawaiResource($pegawai);

        return $this->success($data, 'Data Berhasil Ditampilkan');
    }

    public function update(PegawaiRequest $request, string $id)
    {
        \Log::info('[PegawaiController@update] ID: ' . $id);
        \Log::info('[PegawaiController@update] Payload:', $request->all());

        $pegawai                = Pegawai::findOrFail($id);
        $pegawai->nip           = $request->nip;
        $pegawai->golongan_id   = $request->golongan_id;
        $pegawai->jabatan_id    = $request->jabatan_id;
        $pegawai->unit_kerja_id = $request->unit_kerja_id;
        $pegawai->nama_lengkap  = $request->nama_lengkap;
        $pegawai->tempat_lahir  = $request->tempat_lahir;
        $pegawai->alamat        = $request->alamat;
        $pegawai->tanggal_lahir = $request->tanggal_lahir;
        $pegawai->jenkel        = $request->jenkel;
        $pegawai->no_hp         = $request->no_hp;
        $pegawai->agama         = $request->agama;
        $pegawai->npwp          = $request->npwp;
        $pegawai->save();

        \Log::info('[PegawaiController@update] Berhasil disimpan untuk ID: ' . $id);

        $data['record'] = new PegawaiResource($pegawai);

        return $this->success($data, 'Data Berhasil Diubah');
    }

    public function ubahProfile(Request $request, string $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $fileName = 'img-' . time() . $file->getClientOriginalName();
            $path     = $file->storeAs('uploads', $fileName, 'public');
            $url      = asset('storage/' . $path);
            $pegawai->foto = $url;
        }

        $pegawai->save();

        $data['record'] = new PegawaiResource($pegawai);

        return $this->success($data, 'Data Berhasil Diubah');
    }

    public function destroy(string $id)
    {
        Pegawai::findOrFail($id)->delete();

        return $this->success(null, 'Data Berhasil Dihapus');
    }

    public function generatePdf()
    {
        $pegawais = Pegawai::with(['golongan', 'jabatan', 'unitKerja'])->get();
        $pdf      = Pdf::loadView('pegawai.pdf', compact('pegawais'));

        return $pdf->download('daftar_pegawai.pdf');
    }
}
