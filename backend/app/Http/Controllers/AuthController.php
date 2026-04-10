<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json([
                'status'  => false,
                'message' => 'Email Atau Password Tidak Ditemukan !',
            ], 400);
        }

        $user = auth('api')->user();

        $data['user']  = $user;
        $data['token'] = $token;

        return $this->success($data, 'Login Berhasil');
    }

    public function logout(Request $request)
    {
        auth('api')->logout();

        return $this->success(null, 'Berhasil Logout');
    }

    public function validateToken(Request $request)
    {
        $data['record'] = new UserResource(auth('api')->user());

        return $this->success($data, 'Data Berhasil Tampil');
    }
}
