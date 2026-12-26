<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $food;

    private Category $allowance;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-15 10:00:00');
        $this->user = User::factory()->create();
        $this->food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $this->allowance = Category::create(['name' => 'Uang Saku', 'type' => 'income']);
        $this->actingAs($this->user);
    }

    public function test_user_can_record_a_transaction(): void
    {
        $this->get('/transactions/create')->assertOk()->assertSee('Makanan')->assertSee('value="2026-12-15"', false);

        $this->post('/transactions', $this->input(['amount' => '1.250.000']))
            ->assertRedirect(route('transactions.index'))->assertSessionHas('status');

        $transaction = $this->user->transactions()->sole();
        $this->assertSame(1250000, $transaction->amount);
        $this->assertSame('2026-12-15', $transaction->transaction_date->toDateString());

        $this->get('/transactions')->assertSee('Makan siang')->assertSee('−Rp1.250.000')->assertDontSee('masih contoh');
        $this->get("/transactions/{$transaction->id}")->assertOk()->assertSee('Selasa, 15 Desember 2026');
    }

    public function test_description_is_optional(): void
    {
        $this->post('/transactions', $this->input(['description' => '']))->assertSessionHasNoErrors();

        $this->assertNull($this->user->transactions()->sole()->description);
        $this->get('/transactions')->assertSee('Makanan');
    }

    public static function invalidInput(): array
    {
        return [
            'jumlah nol' => ['amount', '0', 'Jumlah harus lebih dari 0.'],
            'jumlah minus' => ['amount', '-5000', 'Jumlah harus lebih dari 0.'],
            'jumlah desimal' => ['amount', '25.50', 'Jumlah harus berupa angka bulat.'],
            'jumlah berkoma' => ['amount', '25.000,50', 'Jumlah harus berupa angka bulat.'],
            'jumlah kosong' => ['amount', '', 'Jumlah wajib diisi.'],
            'jumlah terlalu besar' => ['amount', '9999999999999', 'Jumlah terlalu besar.'],
            'tanggal besok' => ['transaction_date', '2026-12-16', 'Tanggal tidak boleh di masa depan.'],
            'tanggal tidak ada' => ['transaction_date', '2026-02-31', 'Tanggal tidak valid.'],
            'kategori bukan angka' => ['category_id', 'abc', 'Kategori harus berupa angka bulat.'],
            'kategori tidak ada' => ['category_id', '999', 'Pilih kategori yang sesuai dengan jenis transaksinya.'],
            'jenis tidak dikenal' => ['type', 'lain', 'Jenis yang dipilih tidak tersedia.'],
        ];
    }

    #[DataProvider('invalidInput')]
    public function test_invalid_input_is_rejected(string $field, string $value, string $message): void
    {
        $this->from('/transactions/create')->post('/transactions', $this->input([$field => $value]))
            ->assertRedirect('/transactions/create')->assertSessionHasErrors([$field => $message]);

        $this->assertSame(0, Transaction::count());
    }

    public function test_category_must_match_the_transaction_type(): void
    {
        $this->post('/transactions', $this->input(['category_id' => $this->allowance->id]))->assertSessionHasErrors('category_id');
        $this->post('/transactions', $this->input(['type' => 'income']))->assertSessionHasErrors('category_id');
        $this->assertSame(0, Transaction::count());
    }

    public function test_form_keeps_the_input_after_an_error(): void
    {
        $this->from('/transactions/create')->followingRedirects()
            ->post('/transactions', $this->input(['amount' => '75.000', 'transaction_date' => '2026-12-20']))
            ->assertSee('Tanggal tidak boleh di masa depan.')->assertSee('value="75.000"', false)->assertSee('value="Makan siang"', false);
    }

    public function test_user_can_change_a_transaction(): void
    {
        $transaction = $this->record();

        $this->get("/transactions/{$transaction->id}/edit")->assertOk()->assertSee('value="20.000"', false);
        $this->put("/transactions/{$transaction->id}", $this->input([
            'type' => 'income', 'category_id' => $this->allowance->id, 'amount' => '600.000', 'transaction_date' => '2026-12-10',
        ]))->assertRedirect(route('transactions.index'));

        $transaction->refresh();
        $this->assertSame(['income', 600000, $this->allowance->id], [$transaction->type, $transaction->amount, $transaction->category_id]);
    }

    public function test_user_can_delete_a_transaction(): void
    {
        $transaction = $this->record();

        $this->get("/transactions/{$transaction->id}")->assertSee('tidak bisa dikembalikan');
        $this->delete("/transactions/{$transaction->id}")->assertRedirect(route('transactions.index'));
        $this->assertModelMissing($transaction);
    }

    public function test_list_shows_the_edit_and_delete_actions(): void
    {
        $transaction = $this->record();

        $this->get('/transactions')->assertSee('Aksi')->assertSee('Ubah transaksi Makan siang')
            ->assertSee(route('transactions.edit', $transaction))->assertSee('akan dihapus dan tidak bisa dikembalikan');
    }

    public function test_user_returns_to_the_same_list_after_a_change(): void
    {
        $transactions = collect(range(1, 16))->map(fn ($number) => $this->record(['description' => "Belanja {$number}"]));
        $list = url('/transactions').'?page=2&type=expense';

        $this->get($list)->assertSee('>Belanja 1<', false);
        $this->put("/transactions/{$transactions[0]->id}", $this->input())->assertRedirect($list);

        // Halaman 2 menjadi kosong, jadi user diarahkan ke halaman terakhir yang masih berisi.
        $this->followingRedirects()->delete("/transactions/{$transactions[0]->id}")
            ->assertSee('Transaksi sudah dihapus.')->assertSee('15 transaksi');
    }

    public function test_other_users_transactions_cannot_be_reached(): void
    {
        $other = $this->record(['description' => 'Rahasia teman'], User::factory()->create());

        $this->get('/transactions')->assertDontSee('Rahasia teman');
        $this->get("/transactions/{$other->id}")->assertNotFound();
        $this->get("/transactions/{$other->id}/edit")->assertNotFound();
        $this->put("/transactions/{$other->id}", $this->input())->assertNotFound();
        $this->delete("/transactions/{$other->id}")->assertNotFound();
        $this->assertSame('Rahasia teman', $other->fresh()->description);
    }

    public function test_user_id_from_the_form_is_ignored(): void
    {
        $other = User::factory()->create();
        $this->post('/transactions', $this->input(['user_id' => $other->id]));

        $this->assertSame(0, $other->transactions()->count());
        $this->assertSame(1, $this->user->transactions()->count());
    }

    public function test_search_and_filters(): void
    {
        $this->record(['description' => 'Kopi susu', 'amount' => 20000, 'transaction_date' => '2026-12-01']);
        $this->record(['description' => 'Nasi goreng', 'amount' => 15000, 'transaction_date' => '2026-12-05']);
        $this->record(['description' => 'Kiriman ibu', 'amount' => 600000, 'transaction_date' => '2026-12-10', 'type' => 'income', 'category_id' => $this->allowance->id]);

        $this->assertList('', ['Kiriman ibu', 'Nasi goreng', 'Kopi susu']);
        $this->assertList('q=KOPI', ['Kopi susu']);
        $this->assertList('type=income', ['Kiriman ibu']);
        $this->assertList("category_id={$this->food->id}", ['Nasi goreng', 'Kopi susu']);
        $this->assertList('from=2026-12-05&to=2026-12-10', ['Kiriman ibu', 'Nasi goreng']);
        $this->assertList('from=2026-12-05&to=2026-12-05', ['Nasi goreng']);
        $this->assertList('sort=oldest', ['Kopi susu', 'Nasi goreng', 'Kiriman ibu']);
        $this->assertList('sort=highest', ['Kiriman ibu', 'Kopi susu', 'Nasi goreng']);
        $this->assertList('sort=lowest', ['Nasi goreng', 'Kopi susu', 'Kiriman ibu']);
        // Isian yang tidak valid diabaikan
        $this->assertList('type=salah&category_id=abc&from=kemarin&sort=acak&q[]=x', ['Kiriman ibu', 'Nasi goreng', 'Kopi susu']);

        $this->get('/transactions?q=tidakada')->assertSee('Tidak ada transaksi yang cocok');
        $this->get('/transactions?type=income&from=2026-12-01&sort=oldest')->assertSee('Filter transaksi (2 aktif)');
        $this->get('/transactions')->assertSeeInOrder(['Filter transaksi', 'Jenis', 'Kategori', 'Dari tanggal', 'Sampai tanggal', 'Urutkan', 'Cari deskripsi', 'Terapkan']);
    }

    public function test_list_is_paginated_and_keeps_the_filter(): void
    {
        foreach (range(1, 16) as $number) {
            $this->record(['description' => "Belanja {$number}"]);
        }

        $this->get('/transactions?type=expense')->assertSee('16 transaksi')->assertSee('Halaman 1 dari 2')
            ->assertSee('type=expense&amp;page=2', false)->assertDontSee('>Belanja 1<', false);
        $this->get('/transactions?type=expense&page=2')->assertSee('>Belanja 1<', false);
    }

    public function test_empty_list_invites_the_user_to_start(): void
    {
        $this->get('/transactions')->assertSee('Belum ada transaksi');
    }

    public function test_description_is_escaped_and_bad_ids_are_not_found(): void
    {
        $this->record(['description' => '<script>alert(1)</script>']);

        $this->get('/transactions')->assertDontSee('<script>alert(1)</script>', false);
        $this->get('/transactions/abc')->assertNotFound();
        $this->get('/transactions/99999999999999999999')->assertNotFound();
    }

    private function input(array $changes = []): array
    {
        return array_merge([
            'type' => 'expense', 'category_id' => $this->food->id, 'amount' => '25.000',
            'transaction_date' => '2026-12-15', 'description' => 'Makan siang',
        ], $changes);
    }

    private function record(array $changes = [], ?User $user = null): Transaction
    {
        return ($user ?? $this->user)->transactions()->create($this->input(array_merge(['amount' => 20000], $changes)));
    }

    private function assertList(string $query, array $expected): void
    {
        $list = $this->get("/transactions?{$query}")->assertOk()->viewData('transactions');
        $this->assertSame($expected, collect($list->items())->pluck('description')->all(), $query);
    }
}
