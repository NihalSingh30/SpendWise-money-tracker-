<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryBudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpendingController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Id di alamat harus berupa angka. Selain itu dianggap halaman tidak ditemukan.
Route::pattern('transaction', '[0-9]{1,18}');
Route::pattern('category', '[0-9]{1,18}');
Route::pattern('budget', '[0-9]{1,18}');
Route::pattern('categoryBudget', '[0-9]{1,18}');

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
    Route::resource('budgets', BudgetController::class)->only(['index', 'store', 'edit', 'update']);
    Route::get('/budgets/{budget}/categories/create', [CategoryBudgetController::class, 'create'])->name('budgets.categories.create');
    Route::post('/budgets/{budget}/categories', [CategoryBudgetController::class, 'store'])->name('budgets.categories.store');
    Route::get('/category-budgets/{categoryBudget}/edit', [CategoryBudgetController::class, 'edit'])->name('budgets.categories.edit');
    Route::put('/category-budgets/{categoryBudget}', [CategoryBudgetController::class, 'update'])->name('budgets.categories.update');
    Route::delete('/category-budgets/{categoryBudget}', [CategoryBudgetController::class, 'destroy'])->name('budgets.categories.destroy');
    Route::get('/spending-control', [SpendingController::class, 'index'])->name('spending-control');
    Route::post('/affordability', [SpendingController::class, 'check'])->name('affordability');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
});

// Hanya untuk role admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
});
