<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AnggotaController;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\PengembalianController;

/*
|--------------------------------------------------------------------------
| Route ADMIN: Register & Login (TANPA TOKEN)
|--------------------------------------------------------------------------
*/

// REGISTER ADMIN
Route::post('/admin/register', [AuthController::class, 'register']);

// LOGIN ADMIN
Route::post('/admin/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Semua route yang butuh token Sanctum
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // LOGOUT ADMIN
    Route::post('/admin/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | CRUD ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index']);
        Route::post('/', [AdminController::class, 'store']);
        Route::get('/{id}', [AdminController::class, 'show']);
        Route::put('/{id}', [AdminController::class, 'update']);
        Route::delete('/{id}', [AdminController::class, 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | CRUD ANGGOTA
    |--------------------------------------------------------------------------
    */
    Route::prefix('anggota')->group(function () {
        Route::get('/', [AnggotaController::class, 'index']);
        Route::post('/', [AnggotaController::class, 'store']);
        Route::get('/{id}', [AnggotaController::class, 'show']);
        Route::put('/{id}', [AnggotaController::class, 'update']);
        Route::delete('/{id}', [AnggotaController::class, 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | CRUD BUKU
    |--------------------------------------------------------------------------
    */
    Route::prefix('buku')->group(function () {
        Route::get('/', [BukuController::class, 'index']);
        Route::post('/', [BukuController::class, 'store']);
        Route::get('/{id}', [BukuController::class, 'show']);
        Route::put('/{id}', [BukuController::class, 'update']);
        Route::delete('/{id}', [BukuController::class, 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | CRUD PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('peminjaman')->group(function () {
        Route::get('/', [PeminjamanController::class, 'index']);
        Route::post('/', [PeminjamanController::class, 'store']);
        Route::get('/{id}', [PeminjamanController::class, 'show']);
        Route::put('/{id}', [PeminjamanController::class, 'update']);
        Route::delete('/{id}', [PeminjamanController::class, 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | CRUD PENGEMBALIAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('pengembalian')->group(function () {
        Route::get('/', [PengembalianController::class, 'index']);
        Route::post('/', [PengembalianController::class, 'store']);
        Route::get('/{id}', [PengembalianController::class, 'show']);
        Route::put('/{id}', [PengembalianController::class, 'update']);
        Route::delete('/{id}', [PengembalianController::class, 'destroy']);
    });

});
