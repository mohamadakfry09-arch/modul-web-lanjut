<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Route untuk welcome page (dashboard)
Route::get('/welcome_mahasiswa', [MahasiswaController::class, 'welcome'])
     ->name('mahasiswa.welcome');

// Resource routes untuk CRUD lengkap
Route::resource('mahasiswa', MahasiswaController::class);

// Atau jika hanya butuh beberapa method:
// Route::resource('mahasiswa', MahasiswaController::class)->only(['store', 'update', 'destroy']);

// Route untuk home
Route::get('/', function () {
    return redirect()->route('mahasiswa.welcome');
});