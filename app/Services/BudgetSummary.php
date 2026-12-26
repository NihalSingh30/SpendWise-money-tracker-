<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;
use App\Support\Rupiah;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

// Semua rumus budget ada di sini, sesuai requirement bagian 5 dan 6.
// Tidak ada hasil yang disimpan ke database. Semuanya dihitung saat halaman dibuka.
class BudgetSummary
{
    // Sebelum tanggal ini data belanja masih terlalu sedikit untuk diprediksi.
    public const PREDICTION_START_DAY = 8;

    /**
     * @param  Collection  $categories  Kategori pengeluaran dengan isi: name, is_fixed, spent, spent_today, limit
     */
    public function __construct(
        public readonly int $budget,
        public readonly Collection $categories,
        private readonly CarbonInterface $today,
    ) {}

    // Mengambil pengeluaran bulan ini per kategori dalam satu query.
    public static function for(Budget $budget): self
    {
        $spending = fn ($query, $from, $to) => $query->where('user_id', $budget->user_id)
            ->whereDate('transaction_date', '>=', $from)
            ->whereDate('transaction_date', '<=', $to);
        $ownLimit = fn ($query) => $query->where('budget_id', $budget->id);

        $categories = Category::availableTo($budget->user_id)
            ->where('type', 'expense')
            ->withSum(['transactions as spent' => fn ($query) => $spending($query, today()->startOfMonth(), today()->endOfMonth())], 'amount')
            ->withSum(['transactions as spent_today' => fn ($query) => $spending($query, today(), today())], 'amount')
            ->withSum(['categoryBudgets as limit' => $ownLimit], 'amount')
            ->withMax(['categoryBudgets as category_budget_id' => $ownLimit], 'id')
            ->orderBy('id')
            ->get()
            ->map(fn ($category) => (object) [
                'id' => $category->id,
                'name' => $category->name,
                'is_fixed' => $category->is_fixed,
                'spent' => (int) $category->spent,
                'spent_today' => (int) $category->spent_today,
                'limit' => (int) $category->limit,
                'category_budget_id' => $category->category_budget_id,
            ]);

        return new self($budget->amount, $categories, today());
    }

    // ---- Budget bulanan ----

    public function spent(): int
    {
        return $this->categories->sum('spent');
    }

    public function remaining(): int
    {
        return $this->budget - $this->spent();
    }

    // Bagian budget bulanan yang belum dibagi ke kategori
    public function unallocated(): int
    {
        return $this->budget - $this->categories->sum('limit');
    }

    // Kategori yang punya budget. Yang paling perlu diperhatikan di atas, tagihan yang aman di bawah.
    public function budgetedCategories(): Collection
    {
        return $this->categories->where('limit', '>', 0)
            ->sortByDesc(function ($category) {
                $isSafeBill = $category->is_fixed && $category->spent <= $category->limit;

                return $isSafeBill ? -1 : $category->spent / $category->limit;
            })
            ->values();
    }

    // Kategori yang sudah dipakai belanja, tetapi belum diberi budget
    public function categoriesWithoutBudget(): Collection
    {
        return $this->categories->where('limit', 0)->where('spent', '>', 0)->sortByDesc('spent')->values();
    }

    public function monthProgress(): int
    {
        return intdiv($this->today->day * 100, $this->today->daysInMonth);
    }

    // ---- Batas harian ----

    // Termasuk hari ini
    public function daysLeft(): int
    {
        return $this->today->daysInMonth - $this->today->day + 1;
    }

    // Tagihan yang budgetnya sudah disiapkan tetapi belum dibayar. Uangnya disisihkan dulu.
    public function unpaidBills(): int
    {
        return $this->bills()->sum(fn ($category) => max($category->limit - $category->spent, 0));
    }

    // Uang yang benar-benar bebas dibelanjakan sampai akhir bulan
    public function freeMoney(): int
    {
        return $this->remaining() - $this->unpaidBills();
    }

    // Membayar tagihan tidak dihitung sebagai belanja hari ini.
    public function spentToday(): int
    {
        return $this->categories->where('is_fixed', false)->sum('spent_today');
    }

    // Belanja hari ini ditambahkan kembali supaya batasnya tetap sepanjang hari.
    public function dailyLimit(): int
    {
        return $this->perDay($this->freeMoney() + $this->spentToday());
    }

    // Negatif berarti batas hari ini sudah terlampaui.
    public function dailyLeft(): int
    {
        return $this->dailyLimit() - $this->spentToday();
    }

    // ---- Prediksi akhir bulan ----

    // Tagihan dihitung sekali. Hanya belanja harian yang dirata-ratakan. Kosong berarti data belum cukup.
    public function prediction(): ?int
    {
        if ($this->today->day < self::PREDICTION_START_DAY) {
            return null;
        }

        $bills = $this->bills()->sum(fn ($category) => max($category->spent, $category->limit));
        $dailySpending = $this->categories->where('is_fixed', false)->sum('spent');

        return $bills + intdiv($dailySpending * $this->today->daysInMonth, $this->today->day);
    }

    // ---- Cek belanja ----

    public function checkPurchase(int $price): object
    {
        $freeMoney = $this->freeMoney();
        $remaining = $this->remaining();

        [$level, $label] = match (true) {
            $freeMoney <= 0 || $price > $freeMoney => ['over', 'Tidak aman'],
            $price > $this->dailyLeft() => ['watch', 'Pertimbangkan'],
            default => ['safe', 'Aman'],
        };

        return (object) [
            'price' => $price,
            'level' => $level,
            'label' => $label,
            'impact' => $remaining > 0 ? round($price * 100 / $remaining, 1) : null,
            'remaining' => $remaining - $price,
            'daily_limit' => $this->perDay($freeMoney + $this->spentToday() - $price),
        ];
    }

    // ---- Peringatan ----

    // Tingkat pemakaian budget: [kelas warna, teks, persen]
    // Tagihan memang dibayar penuh, jadi baru diperingatkan kalau melebihi budgetnya.
    public static function status(int $used, int $limit, bool $isFixed = false): array
    {
        $percent = $limit > 0 ? $used * 100 / $limit : 0;

        return match (true) {
            $percent > 100 => ['over', 'Terlampaui', $percent],
            $isFixed => ['safe', $used > 0 ? 'Sesuai budget' : 'Belum dibayar', $percent],
            $percent >= 80 => ['almost', 'Hampir habis', $percent],
            $percent >= 60 => ['careful', 'Hati-hati', $percent],
            $percent >= 50 => ['watch', 'Mulai waspada', $percent],
            default => ['safe', 'Aman', $percent],
        };
    }

    // Daftar [kelas warna, teks], yang paling penting di atas
    public function warnings(): array
    {
        $warnings = [];

        if ($this->dailyLeft() < 0) {
            $warnings[] = ['over', 'Batas hari ini terlampaui '.Rupiah::format(-$this->dailyLeft()).'. Batas besok otomatis menyesuaikan.'];
        }

        if ($warning = $this->usageWarning('Budget bulan ini', $this->spent(), $this->budget)) {
            $warnings[] = $warning;
        }

        // Tidak perlu diprediksi lagi kalau budgetnya memang sudah terlampaui.
        if ($this->remaining() >= 0 && $this->prediction() > $this->budget) {
            $warnings[] = ['careful', 'Prediksi total pengeluaran bulan ini '.Rupiah::format($this->prediction()).', melebihi budget '.Rupiah::format($this->budget).'.'];
        }

        foreach ($this->budgetedCategories() as $category) {
            if ($warning = $this->usageWarning("Budget {$category->name}", $category->spent, $category->limit, $category->is_fixed)) {
                $warnings[] = $warning;
            }
        }

        return $warnings;
    }

    private function usageWarning(string $name, int $used, int $limit, bool $isFixed = false): ?array
    {
        [$level] = self::status($used, $limit, $isFixed);

        return match ($level) {
            'over' => [$level, "{$name} terlampaui ".Rupiah::format($used - $limit).'.'],
            'almost' => [$level, "{$name} hampir habis, tersisa ".Rupiah::format($limit - $used).'.'],
            default => null,
        };
    }

    // Kategori yang ditandai pengeluaran tetap
    private function bills(): Collection
    {
        return $this->categories->where('is_fixed', true);
    }

    // Dibagi rata ke sisa hari, termasuk hari ini. Dibulatkan ke bawah.
    private function perDay(int $amount): int
    {
        return intdiv(max($amount, 0), $this->daysLeft());
    }
}
