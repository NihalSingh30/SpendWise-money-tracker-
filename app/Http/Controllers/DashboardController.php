<?php

namespace App\Http\Controllers;

use App\Services\BudgetSummary;
use App\Services\SpendingReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $budget = $user->currentBudget();
        $summary = $budget ? BudgetSummary::for($budget) : null;

        // Total semua waktu (untuk saldo) dan total bulan ini, dihitung dalam satu query.
        $totals = $user->transactions()
            ->selectRaw('type, SUM(amount) AS total, SUM(CASE WHEN transaction_date >= ? THEN amount ELSE 0 END) AS this_month', [today()->startOfMonth()->toDateString()])
            ->groupBy('type')->get()->keyBy('type');

        $income = (int) $totals->get('income')?->this_month;
        $expense = (int) $totals->get('expense')?->this_month;
        $balance = (int) $totals->get('income')?->total - (int) $totals->get('expense')?->total;
        $previousBalance = $balance - $income + $expense; // Saldo sebelum bulan ini
        $hasIncome = $totals->has('income');

        $transactions = $user->transactions()->withAggregate('category', 'name')
            ->orderByDesc('transaction_date')->orderByDesc('id')->limit(5)->get();

        $months = (new SpendingReport($user, CarbonImmutable::today()->startOfMonth()))->months();

        return view('dashboard', compact('summary', 'income', 'expense', 'balance', 'previousBalance', 'hasIncome', 'transactions', 'months'));
    }
}
