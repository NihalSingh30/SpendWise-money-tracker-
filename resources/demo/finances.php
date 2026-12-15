<?php

// Snapshot frontend per 24 September. Semua nominal menggunakan rupiah.
$transactions = [
    ['Makan siang', 'QRIS · Warung Nusantara', 'Makanan', 'food', 24, 32000, 'expense'],
    ['Freelance design', 'Transfer · Bank Jago', 'Pemasukan', 'income', 23, 850000, 'income'],
    ['Ojek ke kampus', 'GoPay · GoRide', 'Transportasi', 'transport', 23, 18500, 'expense'],
    ['Print modul kuliah', 'Tunai · Fotokopi Sahabat', 'Pendidikan', 'education', 22, 45000, 'expense'],
    ['Keperluan kos', 'Transfer', 'Lainnya', 'wallet', 22, 384500, 'expense'],
    ['Penjualan buku', 'Transfer', 'Pemasukan', 'income', 22, 350000, 'income'],
    ['Tiket pulang', 'Transfer', 'Transportasi', 'transport', 21, 95000, 'expense'],
    ['Tiket bioskop', 'QRIS', 'Hiburan', 'report', 20, 125000, 'expense'],
    ['Pemasukan paruh waktu', 'Transfer', 'Pemasukan', 'income', 19, 1660000, 'income'],
    ['Belanja bahan masak', 'Debit', 'Makanan', 'food', 18, 140000, 'expense'],
    ['Belanja dapur', 'Debit', 'Makanan', 'food', 16, 260000, 'expense'],
    ['Langganan musik', 'Debit', 'Hiburan', 'report', 14, 65000, 'expense'],
    ['Isi saldo transport', 'Debit', 'Transportasi', 'transport', 13, 95000, 'expense'],
    ['Makan bersama', 'QRIS', 'Makanan', 'food', 12, 125000, 'expense'],
    ['Buku mata kuliah', 'Transfer', 'Pendidikan', 'education', 11, 185000, 'expense'],
    ['Honor asisten lab', 'Transfer', 'Pemasukan', 'income', 10, 980000, 'income'],
    ['Belanja mingguan', 'Debit', 'Makanan', 'food', 9, 260000, 'expense'],
    ['Isi saldo transport', 'Debit', 'Transportasi', 'transport', 7, 70000, 'expense'],
    ['Beli alat tulis', 'QRIS', 'Pendidikan', 'education', 6, 75000, 'expense'],
    ['Tiket bus', 'Debit', 'Transportasi', 'transport', 5, 85000, 'expense'],
    ['Uang saku', 'Transfer', 'Pemasukan', 'income', 4, 1360000, 'income'],
    ['Makan dan minum', 'QRIS', 'Makanan', 'food', 3, 120000, 'expense'],
    ['Belanja awal bulan', 'Debit', 'Makanan', 'food', 2, 180000, 'expense'],
];

$categoryLimits = ['Makanan' => 1200000, 'Transportasi' => 700000, 'Pendidikan' => 800000, 'Hiburan' => 500000, 'Lainnya' => 300000];
$categorySpending = array_fill_keys(array_keys($categoryLimits), 0);
$dailySpending = array_fill(1, 24, 0);
$weeks = [
    ['1–7 Sep', 0, 0],
    ['8–14 Sep', 0, 0],
    ['15–21 Sep', 0, 0],
    ['22–24 Sep', 0, 0],
];
$incomeTotal = $expenseTotal = $incomeCount = $expenseCount = 0;

foreach ($transactions as [, , $category, , $day, $amount, $type]) {
    $week = intdiv($day - 1, 7);
    if ($type === 'income') {
        $incomeTotal += $amount;
        $incomeCount++;
        $weeks[$week][1] += $amount;
    } else {
        $expenseTotal += $amount;
        $expenseCount++;
        $weeks[$week][2] += $amount;
        $dailySpending[$day] += $amount;
        $categorySpending[$category] += $amount;
    }
}

$budgetCategories = [];
foreach ($categoryLimits as $category => $limit) {
    $budgetCategories[] = [$category, $limit, $categorySpending[$category]];
}

$monthDays = 30;
$daysPassed = count($dailySpending);
$remainingDays = $monthDays - $daysPassed + 1;
$monthlyBudget = array_sum($categoryLimits);
$remainingBudget = $monthlyBudget - $expenseTotal;
$average = $expenseTotal / $daysPassed;

return [
    'transactions' => $transactions,
    'budgetCategories' => $budgetCategories,
    'dailySpending' => $dailySpending,
    'categorySpending' => $categorySpending,
    'weeks' => $weeks,
    'incomeTotal' => $incomeTotal,
    'expenseTotal' => $expenseTotal,
    'incomeCount' => $incomeCount,
    'expenseCount' => $expenseCount,
    'monthlyBudget' => $monthlyBudget,
    'remainingBudget' => $remainingBudget,
    'remainingDays' => $remainingDays,
    'daysPassed' => $daysPassed,
    'averageSpending' => $average,
    'dailyLimit' => (int) floor(max($remainingBudget, 0) / $remainingDays),
    'predictedExpense' => (int) round($average * $monthDays),
    'previousExpense' => 2532000,
];
