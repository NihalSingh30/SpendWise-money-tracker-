<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class SpendWisePreview
{
    public static function url(string $page, array $query = []): string
    {
        $path = match ($page) {
            'landing' => '', 'transaction-create' => 'transactions/create',
            'transaction-edit' => 'transactions/edit', 'transaction-detail' => 'transactions/detail',
            'admin' => 'admin', 'admin-users' => 'admin/users',
            'admin-categories' => 'admin/categories', 'admin-analytics' => 'admin/analytics',
            default => $page,
        };
        return url('/'.$path).($query ? '?'.http_build_query($query) : '');
    }

    public static function seed(): array
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $categories = [
            1 => ['name' => 'Makanan', 'type' => 'expense', 'fixed' => false],
            2 => ['name' => 'Transportasi', 'type' => 'expense', 'fixed' => false],
            3 => ['name' => 'Pendidikan', 'type' => 'expense', 'fixed' => false],
            4 => ['name' => 'Hiburan', 'type' => 'expense', 'fixed' => false],
            5 => ['name' => 'Belanja', 'type' => 'expense', 'fixed' => false],
            6 => ['name' => 'Tagihan', 'type' => 'expense', 'fixed' => true],
            7 => ['name' => 'Kesehatan', 'type' => 'expense', 'fixed' => false],
            8 => ['name' => 'Lainnya', 'type' => 'expense', 'fixed' => false],
            9 => ['name' => 'Uang Saku', 'type' => 'income', 'fixed' => false],
            10 => ['name' => 'Penghasilan', 'type' => 'income', 'fixed' => false],
            11 => ['name' => 'Bonus/Hadiah', 'type' => 'income', 'fixed' => false],
            12 => ['name' => 'Lainnya', 'type' => 'income', 'fixed' => false],
        ];
        $rows = [
            ['income', 9, 3000000, 0, 'Uang saku bulanan'],
            ['income', 10, 750000, 2, 'Freelance desain'],
            ['expense', 6, 900000, 3, 'Uang kos'],
            ['expense', 1, 350000, 4, 'Makan dan kebutuhan harian'],
            ['expense', 2, 125000, 2, 'Transportasi kampus'],
            ['expense', 3, 180000, 1, 'Buku kuliah'],
            ['expense', 1, 95000, 0, 'Makan siang'],
            ['expense', 4, 60000, 0, 'Langganan hiburan'],
        ];
        $transactions = [];
        foreach ($rows as $i => [$type, $category, $amount, $ago, $description]) {
            $date = $today->subDays(min($ago, $today->day - 1))->toDateString();
            $transactions[$i + 1] = compact('type', 'category', 'amount', 'date', 'description');
        }
        foreach ([1 => [3200000, 2140000], 2 => [3100000, 2280000], 3 => [3000000, 2450000], 4 => [3000000, 2300000], 5 => [2900000, 2180000]] as $months => [$in, $out]) {
            $date = $today->startOfMonth()->subMonths($months)->addDays(5)->toDateString();
            $transactions[] = ['type'=>'income', 'category'=>9, 'amount'=>$in, 'date'=>$date, 'description'=>'Uang saku bulanan'];
            $transactions[] = ['type'=>'expense', 'category'=>1, 'amount'=>$out, 'date'=>$date, 'description'=>'Pengeluaran bulan sebelumnya'];
        }
        return [
            'name' => 'Nadia Putri', 'email' => 'nadia@example.com',
            'categories' => $categories, 'transactions' => $transactions,
            'budget' => 2500000, 'allocations' => [1 => 650000, 2 => 250000, 3 => 250000, 4 => 150000, 6 => 900000],
            'base_budget' => 2500000, 'base_allocations' => [1 => 650000, 2 => 250000, 3 => 250000, 4 => 150000, 6 => 900000],
            'budget_month' => $today->format('Y-m'), 'next_id' => 100,
        ];
    }

    public static function calculate(array $data, ?CarbonImmutable $today = null): array
    {
        $today ??= CarbonImmutable::now('Asia/Jakarta');
        $month = $today->format('Y-m');
        $income = $expense = $balance = $daily = 0;
        $byCategory = $byDay = [];
        foreach ($data['transactions'] as $t) {
            $balance += $t['type'] === 'income' ? $t['amount'] : -$t['amount'];
            if (!str_starts_with($t['date'], $month)) continue;
            if ($t['type'] === 'income') { $income += $t['amount']; continue; }
            $expense += $t['amount'];
            $byCategory[$t['category']] = ($byCategory[$t['category']] ?? 0) + $t['amount'];
            $byDay[$t['date']] = ($byDay[$t['date']] ?? 0) + $t['amount'];
            if (!$data['categories'][$t['category']]['fixed']) $daily += $t['amount'];
        }
        $unpaid = $fixedMonth = 0;
        foreach ($data['categories'] as $id => $c) {
            if (!$c['fixed'] || $c['type'] !== 'expense') continue;
            $paid = $byCategory[$id] ?? 0;
            $allocated = $data['allocations'][$id] ?? 0;
            $unpaid += max($allocated - $paid, 0);
            $fixedMonth += max($paid, $allocated);
        }
        $remaining = $data['budget'] - $expense;
        $free = $remaining - $unpaid;
        $days = max(1, $today->daysInMonth - $today->day + 1);
        $spentToday = 0;
        foreach ($data['transactions'] as $t) {
            if ($t['type'] === 'expense' && $t['date'] === $today->toDateString() && !$data['categories'][$t['category']]['fixed']) $spentToday += $t['amount'];
        }
        $limit = intdiv(max($free + $spentToday, 0), $days);
        $forecast = $today->day < 8 ? null : $fixedMonth + (int) floor($daily / $today->day * $today->daysInMonth);
        return compact('income', 'expense', 'balance', 'byCategory', 'byDay', 'remaining', 'free', 'unpaid', 'days', 'limit', 'spentToday', 'forecast', 'today') + ['leftToday' => $limit - $spentToday];
    }

    public static function status(float $percent): array
    {
        return match (true) {
            $percent < 50 => ['Aman', 'safe'],
            $percent < 60 => ['Mulai waspada', 'watch'],
            $percent < 80 => ['Hati-hati', 'caution'],
            $percent <= 100 => ['Hampir habis', 'high'],
            default => ['Terlampaui', 'over'],
        };
    }
}
