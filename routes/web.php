<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\bukuController;
use App\Models\buku;

//login
Route::get('/', [loginController::class, 'index'])->name('halaman.login');
Route::post('/login/proses', [loginController::class, 'login'])->name('proses.login');

//User
Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
Route::get('/user/detail/{id}', [bukuController::class, 'detail'])->name('user.detail');

//admin
Route::get('/admin/dashboard', [adminController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/detail/{id}', [bukuController::class, 'detail'])->name('admin.detail');
Route::get('/admin/tambah', [bukuController::class, 'create'])->name('admin.tambah.buku');
Route::post('/admin/tambah', [bukuController::class, 'store'])->name('tambah.buku');
Route::get('/admin/ubah/{id}', [bukuController::class, 'edit'])->name('admin.ubah.buku');
Route::put('admin/ubah/{id}', [bukuController::class, 'update'])->name('ubah.buku');
