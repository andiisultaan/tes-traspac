<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\PagingResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $users = User::where(function ($f) use ($q) {
            if ($q) {
                $f->where('email', 'LIKE', '%' . $q . '%');
            }
        })->paginate(10);

        $data['records'] = UserResource::collection($users);
        $data['paging']  = new PagingResource($users);

        return $this->success($data, 'data berhasil di ambil');
    }

    public function store(UserRequest $request)
    {
        $user           = new User;
        $user->email    = $request->email;
        $user->username = $request->username;
        $user->password = $request->password;
        $user->save();

        $data['record'] = new UserResource($user);

        return $this->success($data, 'Data Berhasil Disimpan');
    }

    public function show(string $id)
    {
        $user           = User::findOrFail($id);
        $data['record'] = new UserResource($user);

        return $this->success($data, 'Data Berhasil Ditampilkan');
    }

    public function update(UserRequest $request, string $id)
    {
        $user           = User::findOrFail($id);
        $user->email    = $request->email;
        $user->username = $request->username;
        $user->password = $request->password;
        $user->save();

        $data['record'] = new UserResource($user);

        return $this->success($data, 'Data Berhasil Diubah');
    }

    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();

        return $this->success(null, 'Data Berhasil Dihapus');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth('api')->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'respon_status' => ['status' => 'ERROR', 'message' => 'Password lama tidak sesuai.'],
            ], 400);
        }

        $user->password = $request->new_password;
        $user->save();

        return $this->success(null, 'Password Berhasil Diubah');
    }
}
