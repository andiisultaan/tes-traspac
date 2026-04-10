<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitKerjaRequest;
use App\Http\Resources\UnitKerjaResource;
use App\Http\Resources\PagingResource;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $unitkerjas = UnitKerja::where(function ($f) use ($q) {
            if ($q) {
                $f->where('nama_unit', 'LIKE', '%' . $q . '%');
            }
        })->paginate(10);

        $data['records'] = UnitKerjaResource::collection($unitkerjas);
        $data['paging']  = new PagingResource($unitkerjas);

        return $this->success($data, 'data berhasil di ambil');
    }

    public function store(UnitKerjaRequest $request)
    {
        $unitkerja               = new UnitKerja;
        $unitkerja->nama_unit    = $request->nama_unit;
        $unitkerja->tempat_kerja = $request->tempat_kerja;
        $unitkerja->save();

        $data['record'] = new UnitKerjaResource($unitkerja);

        return $this->success($data, 'Data Berhasil Disimpan');
    }

    public function show(string $id)
    {
        $unitkerja      = UnitKerja::findOrFail($id);
        $data['record'] = new UnitKerjaResource($unitkerja);

        return $this->success($data, 'Data Berhasil Ditampilkan');
    }

    public function update(UnitKerjaRequest $request, string $id)
    {
        $unitkerja               = UnitKerja::findOrFail($id);
        $unitkerja->nama_unit    = $request->nama_unit;
        $unitkerja->tempat_kerja = $request->tempat_kerja;
        $unitkerja->save();

        $data['record'] = new UnitKerjaResource($unitkerja);

        return $this->success($data, 'Data Berhasil Diubah');
    }

    public function destroy(string $id)
    {
        UnitKerja::findOrFail($id)->delete();

        return $this->success(null, 'Data Berhasil Dihapus');
    }
}
