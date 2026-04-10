<?php

namespace App\Http\Controllers;

use App\Http\Requests\JabatanRequest;
use App\Http\Resources\JabatanResource;
use App\Http\Resources\PagingResource;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $jabatans = Jabatan::where(function ($f) use ($q) {
            if ($q) {
                $f->where('nama_jabatan', 'LIKE', '%' . $q . '%');
            }
        })->paginate(10);

        $data['records'] = JabatanResource::collection($jabatans);
        $data['paging']  = new PagingResource($jabatans);

        return $this->success($data, 'data berhasil di ambil');
    }

    public function store(JabatanRequest $request)
    {
        $jabatan               = new Jabatan;
        $jabatan->kode_eselon  = $request->kode_eselon;
        $jabatan->nama_jabatan = $request->nama_jabatan;
        $jabatan->save();

        $data['record'] = new JabatanResource($jabatan);

        return $this->success($data, 'Data Berhasil Disimpan');
    }

    public function show(string $id)
    {
        $jabatan        = Jabatan::findOrFail($id);
        $data['record'] = new JabatanResource($jabatan);

        return $this->success($data, 'Data Berhasil Ditampilkan');
    }

    public function update(JabatanRequest $request, string $id)
    {
        $jabatan               = Jabatan::findOrFail($id);
        $jabatan->kode_eselon  = $request->kode_eselon;
        $jabatan->nama_jabatan = $request->nama_jabatan;
        $jabatan->save();

        $data['record'] = new JabatanResource($jabatan);

        return $this->success($data, 'Data Berhasil Diubah');
    }

    public function destroy(string $id)
    {
        Jabatan::findOrFail($id)->delete();

        return $this->success(null, 'Data Berhasil Dihapus');
    }
}
