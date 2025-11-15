<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;

// Route default (menampilkan halaman welcome)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Protected Routes (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {

    // Dashboard dan Profile
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');

    // CRUD Kontak
    Route::resource('kontaks', KontakController::class);
    // Route ini otomatis membuat:
    // index, create, store, edit, update, destroy (untuk /kontaks)

    // CRUD Mahasiswa (kecuali show)
    Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);

    // Route tambahan untuk data JSON Mahasiswa
    Route::get('/mahasiswa/get-data', [MahasiswaController::class, 'getData'])->name('mahasiswa.get-data');
});