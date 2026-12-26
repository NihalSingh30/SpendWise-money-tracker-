<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;
use App\Support\Rupiah;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class BudgetSummary
{
    public const PREDICTION_START_DAY = 8;

    public function __construct(
        public readonly int $budget,
        public readonly Collection $categories,
        private readonly CarbonInterface $today,
    ) {}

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

    public function spent(): int
    {
        return $this->categories->sum('spent');
    }

    public function remaining(): int
    {
        return $this->budget - $this->spent();
    }

    public function unallocated(): int
    {
        return $this->budget - $this->categories->sum('limit');
    }

    public function budgetedCategories(): Collection
    {
        return $this->categories->where('limit', '>', 0)
            ->sortByDesc(function ($category) {
                $isSafeBill = $category->is_fixed && $category->spent <= $category->limit;

                return $isSafeBill ? -1 : $category->spent / $category->limit;
            })
            ->values();
    }

    public function categoriesWithoutBudget(): Collection
    {
        return $this->categories->where('limit', 0)->where('spent', '>', 0)->sortByDesc('spent')->values();
    }

    public function monthProgress(): int
    {
        return intdiv($this->today->day * 100, $this->today->daysInMonth);
    }

    public function daysLeft(): int
    {
        return $this->today->daysInMonth - $this->today->day + 1;
    }

    public function unpaidBills(): int
    {
        return $this->bills()->sum(fn ($category) => max($category->limit - $category->spent, 0));
    }

    public function freeMoney(): int
    {
        return $this->remaining() - $this->unpaidBills();
    }

    public function spentToday(): int
    {
        return $this->categories->where('is_fixed', false)->sum('spent_today');
    }

    public function dailyLimit(): int
    {
        return $this->perDay($this->freeMoney() + $this->spentToday());
    }

    public function dailyLeft(): int
    {
        return $this->dailyLimit() - $this->spentToday();
    }

    public function prediction(): ?int
    {
        if ($this->today->day < self::PREDICTION_START_DAY) {
            return null;
        }

        $bills = $this->bills()->sum(fn ($category) => max($category->spent, $category->limit));
        $dailySpending = $this->categories->where('is_fixed', false)->sum('spent');

        return $bills + intdiv($dailySpending * $this->today->daysInMonth, $this->today->day);
    }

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

    public static function status(int $used, int $limit, bool $isFixed = false): array
    {
        $percent = $limit > 0 ? $used * 100 / $limit : 0;

        return match (true) {
            $percent > 100 => ['over', 'Terlampaui', $percent],
            $isFixed => ['safe', $used > 0 ? 'Sesuai budget' : 'Belum dibayar', $percent],
            $percent >= 100 => ['almost', 'Sudah habis', $percent],
            $percent >= 80 => ['almost', 'Hampir habis', $percent],
            $percent >= 60 => ['careful', 'Hati-hati', $percent],
            $percent >= 50 => ['watch', 'Mulai waspada', $percent],
            default => ['safe', 'Aman', $percent],
        };
    }

    public function warnings(): array
    {
        $warnings = [];

        if ($this->dailyLeft() < 0) {
            $warnings[] = ['over', 'Batas hari ini terlampaui '.Rupiah::format(-$this->dailyLeft()).'. Batas besok otomatis menyesuaikan.'];
        }

        if ($warning = $this->usageWarning('Budget bulan ini', $this->spent(), $this->budget)) {
            $warnings[] = $warning;
        }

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
            'almost' => [$level, $used === $limit ? "{$name} sudah habis." : "{$name} hampir habis, tersisa ".Rupiah::format($limit - $used).'.'],
            default => null,
        };
    }

    private function bills(): Collection
    {
        return $this->categories->where('is_fixed', true);
    }

    private function perDay(int $amount): int
    {
        return intdiv(max($amount, 0), $this->daysLeft());
    }
}
