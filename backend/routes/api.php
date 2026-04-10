<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UnitKerjaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/generate-pdf', [PegawaiController::class, 'generatePdf']);

    Route::middleware(['auth:api'])->group(function () {
        Route::post('/validateToken', [AuthController::class, 'validateToken']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::put('/changePassword', [UserController::class, 'changePassword']);

        Route::apiResource('/user', UserController::class)->except(['edit', 'create']);
        Route::apiResource('/golongan', GolonganController::class)->except(['edit', 'create']);
        Route::apiResource('/jabatan', JabatanController::class)->except(['edit', 'create']);
        Route::apiResource('/unitKerja', UnitKerjaController::class)->except(['edit', 'create']);
        Route::apiResource('/pegawai', PegawaiController::class)->except(['edit', 'create']);
        Route::match(['put', 'patch'], '/ubahProfile/{pegawai}', [PegawaiController::class, 'ubahProfile']);
    });
});
