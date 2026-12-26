<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

class AdminController extends Controller
{
    // Admin hanya melihat jumlah total, bukan transaksi atau kategori pribadi seorang user.
    public function index()
    {
        $userCount = User::where('role', 'user')->count();
        $categoryCount = Category::whereNull('user_id')->count();
        $transactionCount = Transaction::count();

        return view('admin.dashboard', compact('userCount', 'categoryCount', 'transactionCount'));
    }
}
