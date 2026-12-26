<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Services\BudgetSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpendingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $food;

    protected function setUp(): void
    {
        parent::setUp();

        // Contoh A di requirement: hari ke-16, budget 2.000.000, terpakai 1.250.000
        $this->travelTo('2026-11-16 10:00:00');
        $this->user = User::factory()->create();
        $this->food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $this->user->budgets()->create(['amount' => 2000000, 'month' => 11, 'year' => 2026]);
        $this->spend($this->user, 1250000, '2026-11-01');
        $this->actingAs($this->user);
    }

    public function test_dashboard_shows_numbers_from_the_database(): void
    {
        $income = Category::create(['name' => 'Gaji', 'type' => 'income']);
        foreach (['2026-10-31' => 500000, '2026-11-02' => 3000000] as $date => $amount) {
            $this->user->transactions()->create(['category_id' => $income->id, 'type' => 'income', 'amount' => $amount, 'transaction_date' => $date]);
        }

        $this->get('/dashboard')->assertOk()
            ->assertSeeInOrder(['Masih aman dibelanjakan hari ini', 'Rp50.000'])
            ->assertSee('Prediksi total pengeluaran bulan ini Rp2.343.750, melebihi budget Rp2.000.000.')
            ->assertSeeInOrder(['Sisa budget bulan ini', 'Rp750.000', 'Hati-hati, terpakai 62%', 'Bulan sudah berjalan 53%'])
            ->assertSeeInOrder(['Saldo', 'Rp2.250.000', 'Saldo bulan lalu', 'Rp500.000', 'Pemasukan bulan ini', '+Rp3.000.000', 'Pengeluaran bulan ini', '−Rp1.250.000'])
            ->assertDontSee('Saldomu minus');
    }

    public function test_each_page_only_shows_its_own_information(): void
    {
        $this->get('/budgets')->assertOk()->assertDontSee('Perlu diperhatikan');
        $this->get('/spending-control')->assertOk()
            ->assertSeeInOrder(['Masih aman dibelanjakan hari ini', 'Rp50.000', 'Mau beli apa?'])
            ->assertDontSee('Prediksi total')->assertDontSee('Dari mana angka batasnya');

        // Belum ada pemasukan, jadi saldo minus diberi penjelasan.
        $this->get('/dashboard')->assertSeeInOrder(['Saldo', '−Rp1.250.000', 'Saldomu minus karena belum ada pemasukan'])
            ->assertDontSee('Saldo bulan lalu');
    }

    public function test_only_this_month_and_this_user_are_counted(): void
    {
        $this->spend($this->user, 111, '2026-10-31');
        $this->spend(User::factory()->create(), 222, '2026-11-10');
        $this->spend($this->user, 30000, '2026-11-16');

        $summary = BudgetSummary::for($this->user->currentBudget());

        $this->assertSame([1280000, 30000], [$summary->spent(), $summary->spentToday()]);
        $this->assertSame([50000, 20000], [$summary->dailyLimit(), $summary->dailyLeft()]);
    }

    public function test_last_day_of_the_month_is_counted(): void
    {
        $this->travelTo('2026-11-30 23:30:00');
        $this->spend($this->user, 50000, '2026-11-30');

        $this->assertSame(1300000, BudgetSummary::for($this->user->currentBudget())->spent());
    }

    public function test_exceeded_daily_limit_is_shown(): void
    {
        $this->spend($this->user, 80000, '2026-11-16');

        $this->get('/dashboard')->assertSeeInOrder(['Batas hari ini terlampaui', 'Rp30.000']);
        $this->get('/spending-control')->assertSeeInOrder(['Batas hari ini terlampaui', 'Rp30.000', 'Mau beli apa?']);
        $this->get('/dashboard')->assertSee('Perlu diperhatikan');
    }

    public function test_purchase_check_shows_the_result_without_saving(): void
    {
        $this->followingRedirects()->post('/affordability', ['item' => 'Sepatu <b>', 'price' => '300.000'])->assertOk()
            ->assertSee('Sepatu <b>')
            ->assertSee('Pertimbangkan')
            ->assertSeeInOrder(['Memakai sisa budget', '40%', 'Rp300.000', 'dari', 'Rp750.000', 'Rp450.000', 'Rp30.000', 'Sekarang', 'Rp50.000'])
            ->assertSee('belum dicatat sebagai transaksi');

        $this->assertDatabaseCount('transactions', 1);
        $this->get('/spending-control')->assertOk()->assertSee('Arti hasilnya')->assertDontSee('Memakai sisa budget');
    }

    public function test_invalid_purchase_is_rejected(): void
    {
        $this->post('/affordability', ['item' => '', 'price' => '0'])
            ->assertSessionHasErrors(['item' => 'Nama barang wajib diisi.', 'price' => 'Harga harus lebih dari 0.']);
        $this->post('/affordability', ['item' => 'Sepatu', 'price' => 'mahal'])->assertSessionHasErrors('price');
    }

    public function test_paid_bill_is_not_a_warning(): void
    {
        $rent = Category::create(['name' => 'Kos', 'type' => 'expense', 'is_fixed' => true]);
        $budget = $this->user->currentBudget();
        $budget->update(['amount' => 5000000]);
        $budget->setCategory($rent->id, 1000000);

        $this->get('/budgets')->assertSee('Belum dibayar, terpakai 0%')->assertDontSee('Perlu diperhatikan');
        $this->get('/dashboard')->assertSeeTextInOrder(['Disisihkan untuk tagihan', '−Rp1.000.000']);

        // Sisa budget cukup, tetapi sebagian disisihkan untuk tagihan. Alasannya harus tertulis.
        $this->followingRedirects()->post('/affordability', ['item' => 'Laptop', 'price' => '3.000.000'])
            ->assertSeeInOrder(['Tidak aman', 'yaitu', 'Rp2.750.000', 'Rp1.000.000', 'sudah disisihkan untuk tagihan']);

        $this->user->transactions()->create(['category_id' => $rent->id, 'type' => 'expense', 'amount' => 1000000, 'transaction_date' => '2026-11-16']);
        $this->get('/budgets')->assertSee('Sesuai budget, terpakai 100%')->assertDontSee('Budget Kos hampir habis');
        $this->get('/dashboard')->assertDontSee('Disisihkan untuk tagihan');
    }

    private function spend(User $user, int $amount, string $date): void
    {
        $user->transactions()->create(['category_id' => $this->food->id, 'type' => 'expense', 'amount' => $amount, 'transaction_date' => $date]);
    }

    public function test_new_user_sees_the_guide_until_budget_and_transaction_exist(): void
    {
        $newUser = User::factory()->create();
        $this->actingAs($newUser)->get('/dashboard')->assertOk()
            ->assertSeeInOrder(['Mulai dari sini', 'Dua langkah', 'Atur budget dulu', 'Catat transaksi pertama'])
            ->assertDontSee('Coba Cek belanja');

        $newUser->budgets()->create(['amount' => 2000000, 'month' => 11, 'year' => 2026]);
        $this->get('/dashboard')->assertSee('Mulai dari sini')->assertSee('Masih aman dibelanjakan hari ini');

        $this->spend($newUser, 20000, '2026-11-16');
        $this->get('/dashboard')->assertDontSee('Mulai dari sini');
    }
}
