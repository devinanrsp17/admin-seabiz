<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\HargaController;
use App\Models\Harga;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $hargaTerbaru = Harga::latest()->first();

    $totalKomoditas = Harga::count();

    $komoditas = Harga::latest()
        ->take(5)
        ->get();

    return view('welcome', compact(
        'hargaTerbaru',
        'totalKomoditas',
        'komoditas'
    ));
});

Route::view('/admin-choice', 'admin-choice');

// ================= DASHBOARD =================
Route::get('/dashboard', [HargaController::class, 'dashboard'])
    ->middleware('auth');

// ================= KELOLA HARGA =================
Route::get('/kelola-harga', [HargaController::class, 'index'])
    ->middleware('auth');

Route::post('/tambah-harga', [HargaController::class, 'store'])
    ->middleware('auth');

Route::put('/update-harga/{id}', [HargaController::class, 'update'])
    ->middleware('auth');

Route::delete('/hapus-harga/{id}', [HargaController::class, 'destroy'])
    ->middleware('auth');

// ================= RIWAYAT HARGA =================
Route::get('/riwayat-harga', [HargaController::class, 'riwayat'])
    ->middleware('auth');

// ================= GOOGLE LOGIN =================
Route::get('/auth/google', [GoogleController::class, 'redirect']);

Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

// ================= LOGOUT =================
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// ================= AUTH =================
require __DIR__ . '/auth.php';
