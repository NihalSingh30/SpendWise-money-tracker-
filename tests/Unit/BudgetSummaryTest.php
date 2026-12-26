<?php

namespace Tests\Unit;

use App\Services\BudgetSummary;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BudgetSummaryTest extends TestCase
{
    public function test_example_a_without_bills(): void
    {
        $summary = $this->summary(16, 2000000, [$this->category('Makanan', 1250000)]);

        $this->assertSame(750000, $summary->remaining());
        $this->assertSame(50000, $summary->dailyLimit());
        $this->assertSame(50000, $summary->dailyLeft());
        $this->assertSame(2343750, $summary->prediction());
        $this->assertSame(53, $summary->monthProgress());

        $check = $summary->checkPurchase(300000);
        $this->assertSame([40.0, 450000, 30000, 'Pertimbangkan'], [$check->impact, $check->remaining, $check->daily_limit, $check->label]);
    }

    public function test_example_b_limit_stays_the_same_after_spending_today(): void
    {
        $summary = $this->summary(16, 2000000, [$this->category('Makanan', 1280000, today: 30000)]);

        $this->assertSame(50000, $summary->dailyLimit());
        $this->assertSame(20000, $summary->dailyLeft());
    }

    public function test_example_c_paid_bill_is_counted_once(): void
    {
        $summary = $this->summary(8, 3000000, [
            $this->category('Tagihan', 1000000, limit: 1000000, fixed: true),
            $this->category('Makanan', 400000, today: 50000),
        ]);

        $this->assertSame(1600000, $summary->remaining());
        $this->assertSame(2500000, $summary->prediction());
        $this->assertSame(71739, $summary->dailyLimit());
    }

    public function test_example_d_unpaid_bill_is_set_aside_and_paying_it_changes_nothing(): void
    {
        $before = $this->summary(1, 3000000, [$this->category('Tagihan', 0, limit: 1000000, fixed: true)]);
        $after = $this->summary(1, 3000000, [$this->category('Tagihan', 1000000, today: 1000000, limit: 1000000, fixed: true)]);

        $this->assertSame([66666, 66666], [$before->dailyLimit(), $before->dailyLeft()]);
        $this->assertSame([66666, 66666], [$after->dailyLimit(), $after->dailyLeft()]);
    }

    public function test_prediction_starts_on_day_eight(): void
    {
        $this->assertNull($this->summary(7, 1000000, [$this->category('Makanan', 70000)])->prediction());
        $this->assertSame(300000, $this->summary(8, 1000000, [$this->category('Makanan', 80000)])->prediction());
    }

    public function test_last_day_and_overspending_do_not_break_the_limit(): void
    {
        $this->assertSame(40000, $this->summary(30, 100000, [$this->category('Makanan', 60000)])->dailyLimit());

        $over = $this->summary(30, 100000, [$this->category('Makanan', 150000, today: 20000)]);
        $this->assertSame([-50000, 0, -20000], [$over->remaining(), $over->dailyLimit(), $over->dailyLeft()]);
    }

    public static function purchases(): array
    {
        return [
            'pas batas hari ini' => [40000, 'Aman'],
            'sedikit di atas batas hari ini' => [40001, 'Pertimbangkan'],
            'pas dana bebas' => [600000, 'Pertimbangkan'],
            'memakai uang tagihan' => [600001, 'Tidak aman'],
        ];
    }

    #[DataProvider('purchases')]
    public function test_purchase_status(int $price, string $label): void
    {
        $summary = $this->summary(16, 1000000, [
            $this->category('Makanan', 250000),
            $this->category('Tagihan', 0, limit: 150000, fixed: true),
        ]);

        $this->assertSame($label, $summary->checkPurchase($price)->label);
    }

    public function test_purchase_without_money_left_is_never_safe(): void
    {
        $check = $this->summary(16, 100000, [$this->category('Makanan', 100000)])->checkPurchase(1);

        $this->assertSame('Tidak aman', $check->label);
        $this->assertNull($check->impact);
        $this->assertSame(0, $check->daily_limit);
    }

    public function test_status_follows_the_agreed_limits(): void
    {
        $labels = array_map(fn ($used) => BudgetSummary::status($used, 1000)[1], [0, 499, 500, 599, 600, 799, 800, 999, 1000, 1001]);

        $this->assertSame(['Aman', 'Aman', 'Mulai waspada', 'Mulai waspada', 'Hati-hati', 'Hati-hati', 'Hampir habis', 'Hampir habis', 'Sudah habis', 'Terlampaui'], $labels);
    }

    public function test_warnings(): void
    {
        $calm = $this->summary(16, 2000000, [
            $this->category('Tagihan', 500000, limit: 500000, fixed: true),
            $this->category('Makanan', 300000, limit: 700000),
        ]);
        $this->assertSame([], $calm->warnings());

        $empty = $this->summary(31, 100000, [$this->category('Makanan', 100000, limit: 100000)]);
        $this->assertSame(['Budget bulan ini sudah habis.', 'Budget Makanan sudah habis.'], array_column($empty->warnings(), 1));

        $busy = $this->summary(16, 1000000, [
            $this->category('Makanan', 750000, today: 100000, limit: 700000),
            $this->category('Hiburan', 80000, limit: 100000),
        ]);
        $this->assertSame([
            'Batas hari ini terlampaui Rp82.000. Batas besok otomatis menyesuaikan.',
            'Budget bulan ini hampir habis, tersisa Rp170.000.',
            'Prediksi total pengeluaran bulan ini Rp1.556.250, melebihi budget Rp1.000.000.',
            'Budget Makanan terlampaui Rp50.000.',
            'Budget Hiburan hampir habis, tersisa Rp20.000.',
        ], array_column($busy->warnings(), 1));
    }

    private function summary(int $day, int $budget, array $categories): BudgetSummary
    {
        return new BudgetSummary($budget, collect($categories), CarbonImmutable::create(2026, 11, $day));
    }

    private function category(string $name, int $spent, int $today = 0, int $limit = 0, bool $fixed = false): object
    {
        return (object) ['name' => $name, 'is_fixed' => $fixed, 'spent' => $spent, 'spent_today' => $today, 'limit' => $limit];
    }
}
