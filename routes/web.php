
<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route Home
Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});

// Route Profile
Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "nama" => "Ahmad Jabar Fikri",
        "nim" => "13242520040",
        "prodi" => "Information Technology",
        "image" => "adidas.jpg",
    ]);
});

// Route Kontak
Route::get('/kontak', function () {
    return view('kontak', [
        "title" => "Kontak",
    ]);
});

// Route Berita
Route::get('/berita', [UserController::class, 'tampilberita']);
Route::get('/berita/{slug}', [UserController::class, 'getberita']);

// Route Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');
Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])->name('tampildata');
Route::post('/editdata/{id}', [MahasiswaController::class, 'editdata'])->name('editdata');
Route::get('/hapusdata/{id}', [MahasiswaController::class, 'hapusdata'])->name('hapusdata');
