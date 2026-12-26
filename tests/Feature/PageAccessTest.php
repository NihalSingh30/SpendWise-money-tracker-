<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function userPages(): array
    {
        return [['/dashboard'], ['/transactions'], ['/transactions/calendar'], ['/budgets'], ['/categories'], ['/analytics'], ['/spending-control']];
    }

    public static function adminPages(): array
    {
        return [['/admin'], ['/admin/users'], ['/admin/categories'], ['/admin/analytics']];
    }

    public function test_public_pages_can_be_opened(): void
    {
        $this->get('/')->assertOk()->assertSee('Buat akun');
        $this->get('/login')->assertOk()->assertSee('Masuk ke akunmu');
        $this->get('/register')->assertOk()->assertSee('Ulangi kata sandi');
    }

    #[DataProvider('userPages')]
    public function test_user_pages_are_only_for_users(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($this->admin())->get($url)->assertRedirect(route('admin.dashboard'));
        $this->actingAs(User::factory()->create())->get($url)->assertOk()->assertSee('Cek belanja')->assertDontSee('Statistik');
    }

    #[DataProvider('adminPages')]
    public function test_admin_pages_are_only_for_admins(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden()->assertSee('khusus admin');
        $this->actingAs($this->admin())->get($url)->assertOk()->assertSee('Statistik')->assertDontSee('Catat transaksi');
    }

    public function test_login_returns_to_the_page_that_was_requested(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-test']);

        $this->get('/budgets')->assertRedirect(route('login'));
        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-test'])->assertRedirect(url('/budgets'));
    }

    public function test_logged_in_accounts_skip_login_and_register(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect(route('dashboard'));
        $this->actingAs($this->admin())->get('/register')->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_dashboard_shows_totals_from_the_database(): void
    {
        User::factory()->count(3)->create();
        Category::create(['name' => 'Makanan', 'type' => 'expense']);

        $this->actingAs($this->admin())->get('/admin')
            ->assertViewHas('userCount', 3)
            ->assertViewHas('categoryCount', 1)
            ->assertViewHas('transactionCount', 0);
    }

    public function test_user_name_is_escaped(): void
    {
        $this->actingAs(User::factory()->create(['name' => '<script>alert(1)</script>']))
            ->get('/dashboard')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_unknown_page_shows_an_indonesian_message(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_hosting_proxy_gives_https_links_but_cannot_change_the_domain(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'situs-lain.test'])
            ->get('/login')->assertOk()
            ->assertSee('https://localhost/css/app.css')
            ->assertDontSee('situs-lain.test');
    }

    public function test_budget_status_follows_the_agreed_limits(): void
    {
        $limits = [49 => 'Aman', 50 => 'Mulai waspada', 60 => 'Hati-hati', 80 => 'Hampir habis', 100 => 'Hampir habis', 101 => 'Terlampaui'];

        foreach ($limits as $used => $label) {
            $this->blade('<x-budget-status :used="$used" :limit="100" />', ['used' => $used])
                ->assertSee("{$label}, terpakai {$used}%");
        }
    }

    private function admin(): User
    {
        return tap(User::factory()->make()->forceFill(['role' => 'admin']))->save();
    }
}
