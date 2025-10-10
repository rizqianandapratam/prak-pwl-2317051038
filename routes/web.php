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
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/profile/{nama}/{npm}/{kelas}', [ProfileController::class, 'profile']);

// Rute untuk UserController (Tetap menggunakan definisi manual)
Route::get('/user', [UserController::class, 'index']);
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');


// HILANGKAN 3 BARIS RUTE MANUAL UNTUK MATAKULIAH DI BAWAH INI:
// Route::get('/matakuliah', [MataKuliahController::class, 'index']);
// Route::get('/matakuliah/create', [MataKuliahController::class, 'create']);
// Route::post('/matakuliah', [MataKuliahController::class, 'store']);

// GANTI DENGAN RESOURCE ROUTE (Ini otomatis membuat matakuliah.index, matakuliah.create, matakuliah.store, dll.)
Route::resource('matakuliah', MataKuliahController::class);
