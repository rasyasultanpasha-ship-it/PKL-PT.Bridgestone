<?php
 
 use App\Http\Controllers\AnggotaController;

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/tambah', [AnggotaController::class, 'create']);

Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');

Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
Route::post('/anggota/update/{id}', [AnggotaController::class, 'update']);
Route::get('/anggota/hapus/{id}', [AnggotaController::class, 'destroy']);

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return redirect('/anggota');
});


