
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

// Route Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.index');

Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
    ->name('mahasiswa.create');

Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
    ->name('mahasiswa.store');

Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class,
    'edit'])->name('mahasiswa.edit');

Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class,
    'update'])->name('mahasiswa.update');

Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class,
    'destroy'])->name('mahasiswa.destroy');

Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])
    ->name('mahasiswa.show');

// Route Beranda
Route::get('/beranda', function () {
    return 'Selamat datang di Halaman Beranda';
});

// Route Jurusan
Route::get('/jurusan/{kode?}', function (?string $kode = 'Semua Jurusan') {
    return "Filter Jurusan: " . $kode;
});
