<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'title' => 'Home',
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Faiz Abdan Nirwana',
        'nim' => '13242520018',
        'prodi' => 'Teknologi Informasi',
        'gambar' => 'images.jpg',
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Contact',
    ]);
});

// Routing Berita
Route::get('/berita', [BeritaController::class, 'tampilberita']);

// Routing Detail Berita
Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

// Routing Data Mahasiswa
Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])
    ->name('datamahasiswa');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->name('mahasiswa');
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])
    ->name('tambahmahasiswa');

Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])
    ->name('insertmahasiswa');

Route::get('/tampildata/{mahasiswa}', [MahasiswaController::class, 'getmahasiswa'])
    ->name('tampildata');
// update
Route::put('/editmahasiswa/{mahasiswa}', [MahasiswaController::class, 'editmahasiswa'])
    ->name('editmahasiswa');

//delete
Route::get('/deletedata/{id}', [MahasiswaController::class, 'deletedata'])
    ->name('deletedata');

