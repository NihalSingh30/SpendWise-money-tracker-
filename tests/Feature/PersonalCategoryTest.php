<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonalCategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $friend;

    private Category $food;

    protected function setUp(): void
    {
        parent::setUp();

        [$this->user, $this->friend] = User::factory()->count(2)->create()->all();
        $this->food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $this->actingAs($this->user);
    }

    public function test_user_can_add_change_and_delete_a_personal_category(): void
    {
        $this->get('/categories')->assertOk()->assertSee('Tambahkan kategori yang belum tersedia')->assertSee('Makanan');
        $this->get('/categories/create')->assertOk()->assertSee('hanya terlihat olehmu');

        $this->post('/categories', ['name' => 'Skincare', 'type' => 'expense'])->assertRedirect(route('categories.index'));
        $category = Category::firstWhere('name', 'Skincare');
        $this->assertSame($this->user->id, $category->user_id);
        $this->get('/categories')->assertSee('Skincare')->assertDontSee('Tambahkan kategori yang belum tersedia');

        $this->get("/categories/{$category->id}/edit")->assertOk();
        $this->put("/categories/{$category->id}", ['name' => 'Kos', 'type' => 'expense', 'is_fixed' => '1'])->assertRedirect(route('categories.index'));
        $this->assertSame(['Kos', true, $this->user->id], array_values($category->fresh()->only('name', 'is_fixed', 'user_id')));

        $this->delete("/categories/{$category->id}")->assertSessionHas('status');
        $this->assertModelMissing($category);
    }

    public function test_personal_category_is_only_visible_to_its_owner(): void
    {
        $this->personal($this->friend, 'Rahasia');

        $this->get('/categories')->assertDontSee('Rahasia');
        $this->get('/transactions')->assertDontSee('Rahasia');
        $this->get('/transactions/create')->assertDontSee('Rahasia')->assertSee('Makanan');
        $this->actingAs($this->admin())->get('/admin/categories')->assertDontSee('Rahasia')->assertSee('Makanan');
        $this->get('/admin')->assertViewHas('categoryCount', 1);

        $this->actingAs($this->friend)->get('/transactions/create')->assertSee('Rahasia')->assertSee('Makanan');
    }

    public function test_categories_of_others_cannot_be_changed(): void
    {
        $friends = $this->personal($this->friend, 'Laundry');
        $input = ['name' => 'Diganti', 'type' => 'expense'];

        foreach ([$friends, $this->food] as $category) {
            $this->get("/categories/{$category->id}/edit")->assertNotFound();
            $this->put("/categories/{$category->id}", $input)->assertNotFound();
            $this->delete("/categories/{$category->id}")->assertNotFound();
        }

        // Admin juga tidak bisa mengubah kategori pribadi
        $this->actingAs($this->admin())->put("/admin/categories/{$friends->id}", $input)->assertNotFound();
        $this->delete("/admin/categories/{$friends->id}")->assertNotFound();
        $this->assertSame(['Laundry', 'Makanan'], Category::orderBy('name')->pluck('name')->all());
    }

    public function test_transaction_accepts_only_default_or_own_categories(): void
    {
        $own = $this->personal($this->user, 'Skincare');
        $friends = $this->personal($this->friend, 'Laundry');
        $income = $this->personal($this->user, 'Beasiswa', 'income');

        $this->record($this->food)->assertSessionHasNoErrors();
        $this->record($own)->assertSessionHasNoErrors();
        $this->record($friends)->assertSessionHasErrors('category_id');
        $this->record($income)->assertSessionHasErrors('category_id');
        $this->assertSame(2, Transaction::count());

        // Setelah dipakai, kategori pribadi tidak bisa dihapus
        $this->delete("/categories/{$own->id}")->assertSessionHas('error');
        $this->assertModelExists($own);
    }

    public function test_names_are_unique_per_user_and_against_the_defaults(): void
    {
        $this->personal($this->friend, 'Laundry');

        $this->post('/categories', ['name' => 'makanan', 'type' => 'expense'])->assertSessionHasErrors('name');
        $this->post('/categories', ['name' => 'Laundry', 'type' => 'expense'])->assertSessionHasNoErrors();
        $this->post('/categories', ['name' => 'LAUNDRY', 'type' => 'expense'])->assertSessionHasErrors('name');
        $this->assertSame(2, Category::where('name', 'Laundry')->count());
    }

    public function test_personal_category_is_marked_when_admin_adds_the_same_name_later(): void
    {
        $own = $this->personal($this->user, 'Skincare');
        $this->record($own);

        $this->actingAs($this->admin())->post('/admin/categories', ['name' => 'Skincare', 'type' => 'expense'])->assertSessionHasNoErrors();
        $default = Category::where('name', 'Skincare')->whereNull('user_id')->sole();

        $this->actingAs($this->user);
        $budget = $this->user->budgets()->create(['amount' => 1000000, 'month' => now()->month, 'year' => now()->year]);

        foreach (['/transactions/create', '/transactions', "/budgets/{$budget->id}/categories/create"] as $url) {
            $this->get($url)->assertOk()
                ->assertSee("<option value=\"{$own->id}\" >Skincare (pribadi)</option>", false)
                ->assertSee("<option value=\"{$default->id}\" >Skincare</option>", false);
        }

        // Transaksi lama tetap di kategori pribadinya.
        $this->assertSame($own->id, $this->user->transactions()->sole()->category_id);
    }

    public function test_usage_is_shown_simply_with_what_to_release_first(): void
    {
        $own = $this->personal($this->user, 'Laundry');
        $this->record($own);
        $this->get('/categories')->assertSee('1 transaksi')->assertDontSee('ada budget')
            ->assertSee('Laundry masih dipakai (1 transaksi). Pindahkan transaksinya')->assertDontSee('Hapus budgetnya');

        // Budget bulan ini dan budget pokok cukup tertulis "ada budget".
        $budget = $this->user->budgets()->create(['amount' => 1000000, 'month' => now()->month, 'year' => now()->year]);
        $budget->setCategory($own->id, 50000);
        $budget->copyTo(null, null);
        $this->get('/categories')->assertSee('1 transaksi, ada budget')->assertDontSee('2 budget')->assertSee('Hapus budgetnya di halaman Budget');
    }

    public function test_owner_from_the_form_is_ignored(): void
    {
        $this->post('/categories', ['name' => 'Laundry', 'type' => 'expense', 'user_id' => $this->friend->id]);
        $this->post('/categories', ['name' => 'Kos', 'type' => 'expense', 'user_id' => '']);

        $this->assertSame([$this->user->id, $this->user->id], Category::whereIn('name', ['Laundry', 'Kos'])->pluck('user_id')->all());
    }

    public function test_database_rejects_duplicate_default_names(): void
    {
        $this->expectException(UniqueConstraintViolationException::class);
        Category::create(['name' => 'MAKANAN', 'type' => 'expense']);
    }

    public function test_deleting_a_user_removes_their_personal_categories(): void
    {
        $own = $this->personal($this->user, 'Skincare');
        $this->record($own);
        // Transaksi dihapus lebih dulu, karena kategori yang masih dipakai dijaga database.
        $this->user->transactions()->delete();
        $this->user->delete();

        $this->assertModelMissing($own);
        $this->assertModelExists($this->food);
    }

    private function personal(User $owner, string $name, string $type = 'expense'): Category
    {
        return tap((new Category)->forceFill(['name' => $name, 'type' => $type, 'user_id' => $owner->id]))->save();
    }

    private function record(Category $category)
    {
        return $this->post('/transactions', [
            'type' => 'expense', 'category_id' => $category->id, 'amount' => '25.000', 'transaction_date' => today()->toDateString(),
        ]);
    }

    private function admin(): User
    {
        return tap(User::factory()->make()->forceFill(['role' => 'admin']))->save();
    }

    public function test_category_made_from_the_budget_form_returns_there_and_is_selected(): void
    {
        $budget = $this->user->budgets()->create(['amount' => 2000000, 'month' => now()->month, 'year' => now()->year]);
        $formUrl = "/budgets/{$budget->id}/categories/create";

        $this->get($formUrl)->assertOk()->assertSee('Buat kategori baru')->assertSee('categories/create?from=budget');
        // Tombol Batal juga kembali ke form budget.
        $this->get('/categories/create?from=budget')->assertOk()
            ->assertSee('Budget hanya untuk kategori pengeluaran')->assertSee('href="'.url($formUrl).'"', false);

        // Jenisnya selalu pengeluaran, apa pun yang dikirim.
        $response = $this->post('/categories', ['name' => 'Skincare', 'type' => 'income', 'from' => 'budget']);
        $category = Category::firstWhere('name', 'Skincare');
        $this->assertSame('expense', $category->type);
        $response->assertRedirect("$formUrl?category={$category->id}");
        $this->get("$formUrl?category={$category->id}")
            ->assertSee('Kategori Skincare sudah dibuat dan dipilih')
            ->assertSee('<option value="'.$category->id.'" selected>', false);
    }

    public function test_category_made_from_the_transaction_form_returns_there_and_is_selected(): void
    {
        $this->get('/transactions/create')->assertSee('categories/create?from=transaction', false);
        $response = $this->post('/categories', ['name' => 'Jualan', 'type' => 'income', 'from' => 'transaction']);
        $income = Category::firstWhere('name', 'Jualan');
        $response->assertRedirect("/transactions/create?category={$income->id}");
        $this->get("/transactions/create?category={$income->id}")
            ->assertSee('value="income" checked', false)->assertSee('<option value="'.$income->id.'" selected>', false);

        // Dari form ubah, kembali ke transaksi yang sama. Transaksinya baru berubah setelah disimpan.
        $this->record($this->food);
        $transaction = $this->user->transactions()->first();
        $this->post('/categories', ['name' => 'Katering', 'type' => 'expense', 'from' => "transaction-{$transaction->id}"])
            ->assertRedirect("/transactions/{$transaction->id}/edit?category=".Category::firstWhere('name', 'Katering')->id);
        $this->assertSame($this->food->id, $transaction->fresh()->category_id);
    }

    public function test_unknown_origin_goes_to_the_category_list(): void
    {
        foreach (['https://contoh.test', 'transaction-x', ['budget'], 'budget'] as $i => $from) { // budget: user ini belum punya budget
            $this->post('/categories', ['name' => "Kategori $i", 'type' => 'expense', 'from' => $from])
                ->assertRedirect(route('categories.index'));
        }

        // Kategori milik orang lain tidak bisa dipilih lewat alamat.
        $friends = Category::forceCreate(['name' => 'Rahasia', 'type' => 'expense', 'user_id' => $this->friend->id]);
        $this->get("/transactions/create?category={$friends->id}")->assertOk()->assertDontSee('Rahasia');
    }
}
