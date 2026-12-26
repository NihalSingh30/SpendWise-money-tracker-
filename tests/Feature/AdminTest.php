<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-16 10:00:00');
        $this->actingAs(tap(User::factory()->make(['name' => 'Admin Uji'])->forceFill(['role' => 'admin']))->save());
    }

    public function test_user_list_shows_accounts_without_admins(): void
    {
        $this->get('/admin/users')->assertOk()->assertSee('Belum ada user');

        User::factory()->create(['name' => 'Raka <b>', 'email' => 'raka@example.com']);
        $this->get('/admin/users')->assertOk()
            ->assertSee('Raka <b>')->assertSee('raka@example.com')->assertSee('16 Des 2026')->assertSee('1 user')
            ->assertViewHas('users', fn ($users) => $users->pluck('name')->all() === ['Raka <b>']);
    }

    public function test_users_can_be_searched_by_name_or_email(): void
    {
        User::factory()->create(['name' => 'Raka', 'email' => 'satu@example.com']);
        User::factory()->create(['name' => 'Dina', 'email' => 'dua@example.com']);

        foreach (['raka' => ['Raka'], 'DUA@' => ['Dina'], '%' => [], 'admin uji' => []] as $search => $names) {
            $this->get('/admin/users?q='.urlencode($search))->assertOk()
                ->assertViewHas('users', fn ($users) => $users->pluck('name')->all() === $names);
        }
        $this->get('/admin/users?q[]=x')->assertOk()->assertSee('Raka');
    }

    public function test_user_list_has_pages(): void
    {
        User::factory()->count(16)->create();

        $this->get('/admin/users')->assertSee('16 user')->assertSee('Halaman 1 dari 2');
        $this->get('/admin/users?page=2')->assertViewHas('users', fn ($users) => $users->count() === 1);
    }

    public function test_statistics_show_counts_without_any_amount(): void
    {
        [$raka, $dina] = User::factory()->count(2)->create()->all();
        $food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $salary = Category::create(['name' => 'Gaji', 'type' => 'income']);
        $private = $raka->categories()->create(['name' => 'Rahasia', 'type' => 'expense']);
        Category::create(['name' => 'Tidak Terpakai', 'type' => 'expense']);

        foreach ([[$raka, $food, 20000], [$dina, $food, 30000], [$raka, $salary, 900000], [$raka, $private, 1000]] as [$user, $category, $amount]) {
            $user->transactions()->create([
                'category_id' => $category->id, 'type' => $category->type, 'amount' => $amount,
                'description' => 'Catatan pribadi', 'transaction_date' => '2026-12-01',
            ]);
        }

        $this->get('/admin/analytics')->assertOk()
            ->assertSeeInOrder(['User terdaftar', '2', 'Transaksi tercatat', '4'])
            ->assertSeeInOrder(['Makanan', '2 transaksi', 'Gaji', '1 transaksi'])
            ->assertDontSee('Rp')->assertDontSee('Rahasia')->assertDontSee('Catatan pribadi')->assertDontSee('Tidak Terpakai')->assertDontSee($raka->email);
    }

    public function test_activity_covers_the_last_fourteen_days(): void
    {
        foreach (['2026-12-02 23:59:59', '2026-12-03 00:00:00', '2026-12-16 09:00:00', '2026-12-16 09:30:00'] as $time) {
            $this->travelTo($time);
            User::factory()->create();
        }
        $this->travelTo('2026-12-16 10:00:00');

        $this->get('/admin/analytics')->assertOk()->assertViewHas('newUsers', fn ($days) => $days->count() === 14
            && $days->first()->title === '3 Desember 2026' && $days->first()->count === 1
            && $days->last()->count === 2 && $days->sum('count') === 3)
            ->assertViewHas('newTransactions', fn ($days) => $days->sum('count') === 0);
    }
}
