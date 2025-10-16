<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MataKuliahController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kamu bisa mendaftarkan semua route aplikasi.
| Route ini otomatis diload oleh RouteServiceProvider.
|
*/

// Halaman utama (welcome)
Route::get('/', function () {
    return view('welcome');
});

// 🔹 Route untuk ProfileController
Route::get('/profile/{nama}/{npm}/{kelas}', [ProfileController::class, 'profile']);

// ===============================================================
// 🔹 ROUTE UNTUK USERCONTROLLER (Modul 6 - List User CRUD)
// ===============================================================
Route::get('/user', [UserController::class, 'index'])->name('list_user');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
Route::get('/user/edit/{uuid}', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/update/{uuid}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/delete/{uuid}', [UserController::class, 'destroy'])->name('user.destroy');

// ===============================================================
// 🔹 ROUTE UNTUK MATAKULIAHCONTROLLER (Modul 6 - Update & Delete)
// ===============================================================
Route::resource('matakuliah', MataKuliahController::class);

// Rute tambahan untuk operasi edit, update, dan delete (UUID/ID)
Route::get('/mata-kuliah/{id}/edit', [MataKuliahController::class, 'edit'])->name('matakuliah.edit');
Route::put('/mata-kuliah/{id}', [MataKuliahController::class, 'update'])->name('matakuliah.update');
Route::delete('/mata-kuliah/{id}', [MataKuliahController::class, 'destroy'])->name('matakuliah.destroy');
