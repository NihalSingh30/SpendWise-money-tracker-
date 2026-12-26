<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // Angka contoh. Diganti data user setelah fitur transaksi dan budget selesai.
        $summary = [
            'daily_limit' => 49200,
            'spent_today' => 18000,
            'budget' => 2000000,
            'spent' => 1280000,
            'month_progress' => 53,
            'prediction' => 1962500,
            'balance' => 1870000,
            'income' => 2500000,
        ];

        $categories = [
            ['name' => 'Tagihan', 'used' => 500000, 'limit' => 500000],
            ['name' => 'Hiburan', 'used' => 90000, 'limit' => 100000],
            ['name' => 'Makanan', 'used' => 480000, 'limit' => 700000],
            ['name' => 'Transportasi', 'used' => 130000, 'limit' => 250000],
            ['name' => 'Belanja', 'used' => 80000, 'limit' => 200000],
        ];

        $months = [
            ['label' => 'Jul', 'total' => 1650000],
            ['label' => 'Agu', 'total' => 1820000],
            ['label' => 'Sep', 'total' => 1740000],
            ['label' => 'Okt', 'total' => 2080000],
            ['label' => 'Nov', 'total' => 1910000],
            ['label' => 'Des', 'total' => 1280000],
        ];

        $transactions = [
            ['name' => 'Makan siang', 'category' => 'Makanan', 'date' => 'Hari ini', 'amount' => -18000],
            ['name' => 'Uang saku mingguan', 'category' => 'Uang Saku', 'date' => 'Kemarin', 'amount' => 600000],
            ['name' => 'Ojek ke kampus', 'category' => 'Transportasi', 'date' => 'Kemarin', 'amount' => -15000],
            ['name' => 'Nonton bioskop', 'category' => 'Hiburan', 'date' => '2 hari lalu', 'amount' => -45000],
        ];

        return view('dashboard', compact('summary', 'categories', 'months', 'transactions'));
    }
}
