<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

// Admin hanya melihat jumlah data, bukan nominal uang, transaksi, budget, atau kategori pribadi user.
class AdminController extends Controller
{
    private const ACTIVITY_DAYS = 14;

    public function index()
    {
        $userCount = User::where('role', 'user')->count();
        $categoryCount = Category::whereNull('user_id')->count();
        $transactionCount = Transaction::count();

        return view('admin.dashboard', compact('userCount', 'categoryCount', 'transactionCount'));
    }

    public function users(Request $request)
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $pattern = '%'.addcslashes($search, '\\%_').'%';

        $users = User::where('role', 'user')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->whereLike('name', $pattern)->orWhereLike('email', $pattern)))
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        return view('admin.users', compact('users', 'search'));
    }

    public function analytics()
    {
        $userCount = User::where('role', 'user')->count();
        $transactionCount = Transaction::count();

        $categories = Category::whereNull('user_id')->withCount('transactions')
            ->orderByDesc('transactions_count')->orderBy('id')->limit(5)->get()
            ->where('transactions_count', '>', 0);

        $newUsers = $this->perDay(User::where('role', 'user'));
        $newTransactions = $this->perDay(Transaction::query());

        return view('admin.analytics', compact('userCount', 'transactionCount', 'categories', 'newUsers', 'newTransactions'));
    }

    // Jumlah data baru per hari selama 14 hari terakhir. Hari tanpa data tetap ada dengan nilai 0.
    private function perDay($query)
    {
        $start = today()->subDays(self::ACTIVITY_DAYS - 1);
        $counts = $query->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) AS day, COUNT(*) AS count')->groupByRaw('DATE(created_at)')
            ->toBase()->pluck('count', 'day');

        return collect(range(0, self::ACTIVITY_DAYS - 1))->map(function ($offset) use ($start, $counts) {
            $date = $start->copy()->addDays($offset);

            return (object) [
                'label' => (string) $date->day,
                'title' => $date->translatedFormat('j F Y'),
                'count' => (int) ($counts[$date->toDateString()] ?? 0),
            ];
        });
    }
}
