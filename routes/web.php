<?php

use App\Http\Controllers\PreviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PreviewController::class, 'show'])->name('landing');
Route::get('/transactions/create', [PreviewController::class, 'show'])->defaults('page', 'transaction-create');
Route::get('/transactions/edit', [PreviewController::class, 'show'])->defaults('page', 'transaction-edit');
Route::get('/transactions/detail', [PreviewController::class, 'show'])->defaults('page', 'transaction-detail');
Route::get('/admin', [PreviewController::class, 'show'])->defaults('page', 'admin');
Route::get('/admin/users', [PreviewController::class, 'show'])->defaults('page', 'admin-users');
Route::get('/admin/categories', [PreviewController::class, 'show'])->defaults('page', 'admin-categories');
Route::get('/admin/analytics', [PreviewController::class, 'show'])->defaults('page', 'admin-analytics');
Route::post('/preview/{action}', [PreviewController::class, 'action'])->name('preview.action');
Route::get('/{page}', [PreviewController::class, 'show'])->where('page', 'login|register|dashboard|transactions|budgets|analytics|spending-control|profile')->name('preview.page');
