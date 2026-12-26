<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_logout_show_a_notification(): void
    {
        $user = User::factory()->create(['name' => 'Raka', 'password' => 'rahasia-test']);

        $this->followingRedirects()->post('/login', ['email' => $user->email, 'password' => 'rahasia-test'])
            ->assertSeeInOrder(['toast--success', 'Berhasil', 'Selamat datang, Raka.']);
        $this->followingRedirects()->post('/logout')
            ->assertSeeInOrder(['toast--success', 'Kamu sudah keluar dari akun.']);
    }

    public function test_failed_action_shows_why_it_failed(): void
    {
        $this->followingRedirects()->from('/login')->post('/login', ['email' => 'salah@example.test', 'password' => 'salah-sekali'])
            ->assertSeeInOrder(['toast--error', 'Gagal', 'Email atau kata sandi salah.'])
            ->assertDontSee('toast--success');

        $this->actingAs(User::factory()->create());
        $this->followingRedirects()->from('/transactions/create')->post('/transactions', [])
            ->assertSeeInOrder(['toast--error', 'Periksa lagi isian yang ditandai merah.']);
    }

    public function test_notification_is_shown_only_once(): void
    {
        $this->actingAs(User::factory()->create());

        $this->followingRedirects()->post('/budgets', ['amount' => '2000000', 'scope' => 'month'])
            ->assertSeeInOrder(['toast--success', 'Budget bulanan sudah disimpan.']);
        $this->get('/budgets')->assertOk()->assertDontSee('data-toast');
    }

    public function test_budget_page_guides_the_user_to_add_a_category_budget(): void
    {
        $user = User::factory()->create();
        $food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $budget = $user->budgets()->create(['amount' => 4000000, 'month' => now()->month, 'year' => now()->year]);
        $user->transactions()->create(['category_id' => $food->id, 'type' => 'expense', 'amount' => 23000, 'transaction_date' => today()]);
        $this->actingAs($user);

        $this->get('/budgets')->assertOk()
            ->assertSee('terpakai kurang dari 1%')
            ->assertSeeInOrder(['Belum ada budget kategori', 'Tambah budget kategori', 'Belanja tanpa budget kategori', 'Rp23.000', 'Makanan', 'Beri budget']);

        // Kategori dari tombol "Beri budget" langsung terpilih di form
        $this->get("/budgets/{$budget->id}/categories/create?category={$food->id}")->assertOk()
            ->assertSee('<option value="'.$food->id.'" selected>', false);

        $this->followingRedirects()->post("/budgets/{$budget->id}/categories", ['category_id' => $food->id, 'amount' => '600000', 'scope' => 'month'])
            ->assertSeeInOrder(['Budget Makanan sudah disimpan.', 'Sudah dibagi ke kategori', 'Rp600.000', 'Belum dibagi', 'Rp3.400.000'])
            ->assertDontSee('Belanja tanpa budget kategori');

        $this->followingRedirects()->delete('/category-budgets/'.$budget->categoryBudgets()->value('id'), ['scope' => 'month'])
            ->assertSee('Budget Makanan sudah dihapus.');
    }
}
