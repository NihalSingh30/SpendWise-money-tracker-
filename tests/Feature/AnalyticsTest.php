<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Services\SpendingReport;
use App\Support\Rupiah;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $food;

    private Category $rent;

    private Category $salary;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-16 10:00:00');
        $this->user = User::factory()->create();
        $this->food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $this->rent = Category::create(['name' => 'Tagihan', 'type' => 'expense', 'is_fixed' => true]);
        $this->salary = Category::create(['name' => 'Gaji', 'type' => 'income']);

        $this->record($this->food, 100000, '2026-12-01');
        $this->record($this->food, 50000, '2026-12-08');
        $this->record($this->food, 60000, '2026-12-08');
        $this->record($this->rent, 790000, '2026-12-05');
        $this->record($this->salary, 3000000, '2026-12-01');
        $this->record($this->food, 400000, '2026-11-16');
        $this->record($this->food, 999, '2026-11-17');
        $this->record($this->food, 77000, '2026-07-01');
        $this->record($this->food, 88000, '2026-06-30');

        // Data user lain tidak boleh ikut terhitung.
        $this->record($this->food, 5555555, '2026-12-08', User::factory()->create());
        $this->actingAs($this->user);
    }

    public function test_totals_are_grouped_by_day_week_and_month(): void
    {
        $report = $this->report('2026-12-01');

        $this->assertSame(1000000, $report->expense());
        $this->assertCount(31, $report->days());
        $this->assertSame(110000, $report->days()[7]->expense);
        $this->assertSame(['1–7' => 890000, '8–14' => 110000, '15–21' => 0, '22–28' => 0, '29–31' => 0], $report->weeks()->pluck('expense', 'label')->all());
        $this->assertSame([77000, 0, 0, 0, 400999, 1000000], $report->months()->pluck('expense')->all());
        $this->assertSame([0, 0, 0, 0, 0, 3000000], $report->months()->pluck('income')->all());
    }

    public function test_february_has_four_weeks(): void
    {
        $this->assertSame(['1–7', '8–14', '15–21', '22–28'], $this->report('2026-02-01')->weeks()->pluck('label')->all());
        $this->assertSame('29', $this->report('2028-02-01')->weeks()->last()->label);
    }

    public function test_largest_category_and_busiest_day(): void
    {
        $report = $this->report('2026-12-01');

        $this->assertSame(['Tagihan' => 790000, 'Makanan' => 210000], $report->categories()->pluck('total', 'name')->all());
        // Tanggal 5 paling besar, tetapi itu tagihan.
        $this->assertSame(['2026-12-08', 110000], [$report->busiestDay()->date->toDateString(), $report->busiestDay()->total]);
        $this->assertNull($this->report('2026-10-01')->busiestDay());
    }

    public function test_running_month_is_compared_up_to_the_same_date(): void
    {
        $running = $this->report('2026-12-01')->comparison();
        $this->assertSame([400000, 600000, '1–16 November 2026'], [$running->previous, $running->difference, $running->period]);

        $this->travelTo('2027-01-10 10:00:00');
        $finished = $this->report('2026-12-01')->comparison();
        $this->assertSame([400999, 599001, 'November 2026'], [$finished->previous, $finished->difference, $finished->period]);
    }

    public function test_comparison_works_when_the_previous_month_is_shorter(): void
    {
        $this->travelTo('2027-03-31 10:00:00');
        $this->record($this->food, 5000, '2027-02-28');

        $comparison = $this->report('2027-03-01')->comparison();
        $this->assertSame([5000, 'Februari 2027'], [$comparison->previous, $comparison->period]);
    }

    public function test_page_shows_the_selected_month(): void
    {
        $this->get('/analytics')->assertOk()
            ->assertSee('Analisis Desember 2026')
            ->assertSeeInOrder(['Rp1.000.000', 'Rp600.000', 'lebih banyak', '1–16 November 2026'])
            ->assertSeeInOrder(['Kategori terbesar', 'Tagihan', 'Hari paling boros', 'Selasa, 8 Des'])
            ->assertSee('79,0%')->assertSee('21,0%')
            ->assertSee('8 Desember 2026: Rp110.000')
            ->assertSee('Desember 2026: pengeluaran Rp1.000.000, pemasukan Rp3.000.000')
            ->assertDontSee('Bulan berikutnya')->assertDontSee('5.555.555');

        $this->get('/analytics?month=2026-11&period=week')->assertOk()
            ->assertSee('Analisis November 2026')->assertSee('15–21 November 2026: Rp400.999')->assertSee('Bulan berikutnya');
        $this->get('/analytics?period=month')->assertSee('November 2026: Rp400.999');
        $this->get('/analytics?month=2025-01')->assertOk()->assertSee('Belum ada transaksi di periode ini.');
    }

    public function test_invalid_address_falls_back_to_this_month(): void
    {
        foreach (['month=2027-01', 'month=abc', 'month=2026-13', 'month[]=2026-11', 'period=tahun', 'period[]=day'] as $query) {
            $this->get("/analytics?{$query}")->assertOk()->assertSee('Analisis Desember 2026');
        }
    }

    public function test_dashboard_chart_uses_real_data(): void
    {
        $this->get('/dashboard')->assertOk()->assertSee('November 2026: Rp400.999')->assertDontSee('masih contoh');
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->assertSee('Belum ada pengeluaran.');
    }

    public function test_short_amounts(): void
    {
        $amounts = [0 => '0', 999 => '999', 45000 => '45 rb', 999999 => '999,9 rb', 1000000 => '1 jt', 1650000 => '1,6 jt', 2500000000 => '2,5 M', 1000000000000 => '1 T'];

        foreach ($amounts as $amount => $text) {
            $this->assertSame($text, Rupiah::short($amount));
        }
    }

    private function report(string $month): SpendingReport
    {
        return new SpendingReport($this->user, CarbonImmutable::parse($month));
    }

    private function record(Category $category, int $amount, string $date, ?User $user = null): void
    {
        ($user ?? $this->user)->transactions()->create([
            'category_id' => $category->id, 'type' => $category->type, 'amount' => $amount, 'transaction_date' => $date,
        ]);
    }
}
