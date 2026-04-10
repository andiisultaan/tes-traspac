<?php

namespace App\Http\Controllers;

use App\Http\Requests\GolonganRequest;
use App\Http\Resources\GolonganResource;
use App\Http\Resources\PagingResource;
use App\Models\Golongan;
use Illuminate\Http\Request;

class GolonganController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $golongans = Golongan::where(function ($f) use ($q) {
            if ($q) {
                $f->where('kode_golongan', 'LIKE', '%' . $q . '%');
            }
        })->paginate(10);

        $data['records'] = GolonganResource::collection($golongans);
        $data['paging']  = new PagingResource($golongans);

        return $this->success($data, 'data berhasil di ambil');
    }

    public function store(GolonganRequest $request)
    {
        $golongan                = new Golongan;
        $golongan->kode_golongan = $request->kode_golongan;
        $golongan->save();

        $data['record'] = new GolonganResource($golongan);

        return $this->success($data, 'Data Berhasil Disimpan');
    }

    public function show(string $id)
    {
        $golongan       = Golongan::findOrFail($id);
        $data['record'] = new GolonganResource($golongan);

        return $this->success($data, 'Data Berhasil Ditampilkan');
    }

    public function update(GolonganRequest $request, string $id)
    {
        $golongan                = Golongan::findOrFail($id);
        $golongan->kode_golongan = $request->kode_golongan;
        $golongan->save();

        $data['record'] = new GolonganResource($golongan);

        return $this->success($data, 'Data Berhasil Diubah');
    }

    public function destroy(string $id)
    {
        Golongan::findOrFail($id)->delete();

        return $this->success(null, 'Data Berhasil Dihapus');
    }
}
