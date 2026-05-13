<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\DinasPengajuanController;

Route::get('/', function () {
    return view('welcome');
});
// Route untuk halaman dashboard berdasarkan peran pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Route untuk halaman dashboard berdasarkan peran pengguna
Route::middleware(['auth'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->middleware('role:admin');

    Route::get('/kecamatan', function () {
        return view('kecamatan.dashboard');
    })->middleware('role:operator_kecamatan');

    Route::get('/dinas', function () {
        return view('dinas.dashboard');
    })->middleware('role:operator_dinas');

});

// Route untuk auto-logout setelah 2 menit tidak aktif
Route::get('/auto-logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    return redirect('/login');

});


/*
|--------------------------------------------------------------------------
| PENGAJUAN OPERATOR_KECAMATAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Ajukan pengajuan
    Route::post(
        '/pengajuan/{id}/ajukan',
        [PengajuanController::class, 'ajukan']
    )->name('pengajuan.ajukan');

    // Dokumen pengajuan
    Route::get(
        '/pengajuan/{id}/dokumen',
        [PengajuanController::class, 'dokumen']
    )->name('pengajuan.dokumen');

    Route::post(
        '/pengajuan/{id}/dokumen',
        [PengajuanController::class, 'uploadDokumen']
    )->name('pengajuan.uploadDokumen');

    // Hapus dokumen
    Route::delete(
        '/dokumen/{id}',
        [PengajuanController::class, 'destroyDokumen']
    )->name('dokumen.destroy');

    // Resource pengajuan
    Route::resource(
        'pengajuan',
        PengajuanController::class
    );

});


/*
|--------------------------------------------------------------------------
| DINAS
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:operator_dinas'
])->group(function () {

    Route::get(
        '/dinas/pengajuan',
        [DinasPengajuanController::class, 'index']
    )->name('dinas.pengajuan.index');

});


// Route untuk proses OCR pada pengajuan dinas
Route::post(
    '/dinas/pengajuan/{id}/ocr',
    [DinasPengajuanController::class, 'prosesOcr']
)->name('dinas.pengajuan.ocr');

//tolak pengajuan dinas
Route::post(
    '/dinas/pengajuan/{id}/tolak',
    [DinasPengajuanController::class, 'tolak']
)->name('dinas.pengajuan.tolak');

//Detail pengajuan dinas
Route::get(
    '/dinas/pengajuan/{id}',
    [DinasPengajuanController::class, 'show']
)->name('dinas.pengajuan.show');

require __DIR__.'/auth.php';
