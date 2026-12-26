<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Id di alamat harus berupa angka. Selain itu dianggap halaman tidak ditemukan.
Route::pattern('transaction', '[0-9]{1,18}');
Route::pattern('category', '[0-9]{1,18}');

Route::view('/', 'landing')->name('home');

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// User dan admin yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Halaman keuangan, hanya untuk role user
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('transactions', TransactionController::class);
    Route::resource('categories', CategoryController::class)->except('show');
    Route::view('/budgets', 'budget')->name('budgets.index');
    Route::view('/analytics', 'coming-soon', ['title' => 'Analisis'])->name('analytics');
    Route::view('/spending-control', 'coming-soon', ['title' => 'Cek belanja'])->name('spending-control');
});

// Hanya untuk role admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::view('/users', 'coming-soon', ['title' => 'User'])->name('users');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::view('/analytics', 'coming-soon', ['title' => 'Statistik'])->name('analytics');
});
