
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;

// ==================================
// FRONT END (BISA DIAKSES PUBLIK)
// ==================================

Route::get('/', function () {
    return view('home', [
        'title' => 'Home',
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'nama' => 'Ahmad Jabar Fikri',
        'nim' => '13242520040',
        'prodi' => 'Information Technology',
        'image' => 'adidas.jpg',
    ]);
});

Route::get('/kontak', function () {
    return view('kontak', [
        'title' => 'Kontak',
    ]);
});

Route::get('/berita', [UserController::class, 'tampilberita']);
Route::get('/berita/{slug}', [UserController::class, 'getberita']);


// ==================================
// AUTHENTICATION
// ==================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================
// BACK END (KHUSUS ADMIN)
// ==================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa');

    Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])
        ->name('tambahmahasiswa');

    Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])
        ->name('insertmahasiswa');

    Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])
        ->name('tampildata');

    Route::post('/editdata/{id}', [MahasiswaController::class, 'editdata'])
        ->name('editdata');

    Route::get('/hapusdata/{id}', [MahasiswaController::class, 'hapusdata'])
        ->name('hapusdata');

});
