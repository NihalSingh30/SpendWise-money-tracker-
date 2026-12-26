<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use App\Support\Rupiah;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

// Data untuk grafik di Ringkasan dan halaman Analisis.
// Database menjumlahkan transaksi per hari, lalu di sini dikelompokkan per minggu dan per bulan.
class SpendingReport
{
    private const MONTHS = 6;

    // Isi: date, type, is_fixed, total
    private Collection $rows;

    public function __construct(private readonly User $user, public readonly CarbonImmutable $month)
    {
        $this->rows = $user->transactions()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->whereDate('transaction_date', '>=', $month->subMonths(self::MONTHS - 1))
            ->whereDate('transaction_date', '<=', $month->endOfMonth())
            ->groupBy('transaction_date', 'transactions.type', 'categories.is_fixed')
            ->selectRaw('transaction_date, transactions.type, categories.is_fixed, SUM(transactions.amount) AS total')
            ->get()
            ->map(fn ($row) => (object) [
                'date' => $row->transaction_date->toDateString(),
                'type' => $row->type,
                'is_fixed' => (bool) $row->is_fixed,
                'total' => (int) $row->total,
            ]);
    }

    public function expense(): int
    {
        return $this->total('expense', $this->month, $this->month->endOfMonth());
    }

    // ---- Isi grafik: label di bawah batang, nama lengkap, dan nilainya ----

    public function days(): Collection
    {
        return collect(range(1, $this->month->daysInMonth))->map(function ($day) {
            $date = $this->month->setDay($day);

            return $this->point((string) $day, $date->translatedFormat('j F Y'), $date, $date);
        });
    }

    // Minggu dihitung dari tanggal 1: 1–7, 8–14, 15–21, 22–28, lalu sisanya.
    public function weeks(): Collection
    {
        return collect(range(1, $this->month->daysInMonth, 7))->map(function ($first) {
            $last = min($first + 6, $this->month->daysInMonth);
            $label = $first === $last ? (string) $first : "{$first}–{$last}";

            return $this->point($label, $label.' '.$this->month->translatedFormat('F Y'), $this->month->setDay($first), $this->month->setDay($last));
        });
    }

    public function months(): Collection
    {
        return collect(range(self::MONTHS - 1, 0))->map(function ($back) {
            $month = $this->month->subMonths($back);

            return $this->point($month->translatedFormat('M'), $month->translatedFormat('F Y'), $month, $month->endOfMonth());
        });
    }

    // ---- Ringkasan bulan yang dipilih ----

    // Kategori pengeluaran, yang terbesar di atas
    public function categories(): Collection
    {
        $inMonth = fn ($query) => $query->where('user_id', $this->user->id)
            ->whereDate('transaction_date', '>=', $this->month)
            ->whereDate('transaction_date', '<=', $this->month->endOfMonth());

        return Category::availableTo($this->user->id)->where('type', 'expense')
            ->withSum(['transactions as total' => $inMonth], 'amount')
            ->orderBy('id')->get()
            ->map(fn ($category) => (object) ['name' => $category->name, 'total' => (int) $category->total])
            ->where('total', '>', 0)->sortByDesc('total')->values();
    }

    // Tagihan tidak dihitung, supaya hari membayar kos tidak selalu menjadi hari paling boros.
    public function busiestDay(): ?object
    {
        $days = $this->rows
            ->filter(fn ($row) => $row->type === 'expense' && ! $row->is_fixed && $row->date >= $this->month->toDateString())
            ->groupBy('date')
            ->map(fn ($rows, $date) => (object) ['date' => CarbonImmutable::parse($date), 'total' => $rows->sum('total')]);

        return $days->sortKeys()->sortByDesc('total')->first();
    }

    // Bulan berjalan dibandingkan sampai tanggal yang sama, supaya adil.
    public function comparison(): object
    {
        $previous = $this->month->subMonth();
        $isRunning = $this->month->isCurrentMonth();
        $lastDay = $isRunning ? min(today()->day, $previous->daysInMonth) : $previous->daysInMonth;
        $previousTotal = $this->total('expense', $previous, $previous->setDay($lastDay));
        $name = $previous->translatedFormat('F Y');

        return (object) [
            'previous' => $previousTotal,
            'difference' => $this->expense() - $previousTotal,
            'period' => $isRunning && $lastDay < $previous->daysInMonth ? "1–{$lastDay} {$name}" : $name,
        ];
    }

    private function point(string $label, string $title, CarbonImmutable $from, CarbonImmutable $to): object
    {
        return (object) [
            'label' => $label,
            'title' => $title,
            'expense' => $this->total('expense', $from, $to),
            'income' => $this->total('income', $from, $to),
        ];
    }

    private function total(string $type, CarbonImmutable $from, CarbonImmutable $to): int
    {
        return $this->rows
            ->where('type', $type)
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->sum('total');
    }
}
