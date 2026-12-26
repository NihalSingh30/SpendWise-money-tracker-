<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(tap(User::factory()->make()->forceFill(['role' => 'admin']))->save());
    }

    public function test_admin_can_add_a_category(): void
    {
        $this->get('/admin/categories/create')->assertOk();
        $this->post('/admin/categories', ['name' => 'Kos', 'type' => 'expense', 'is_fixed' => '1'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertTrue(Category::firstWhere('name', 'Kos')->is_fixed);
        $this->get('/admin/categories')->assertSee('Kos')->assertSee('Pengeluaran tetap')->assertSee('Belum dipakai');
    }

    public function test_income_is_never_a_fixed_expense(): void
    {
        $this->post('/admin/categories', ['name' => 'Beasiswa', 'type' => 'income', 'is_fixed' => '1']);

        $this->assertFalse(Category::firstWhere('name', 'Beasiswa')->is_fixed);
    }

    public function test_name_must_be_unique_within_its_type(): void
    {
        $food = Category::create(['name' => 'Makanan', 'type' => 'expense']);

        $this->post('/admin/categories', ['name' => 'makanan', 'type' => 'expense'])->assertSessionHasErrors('name');
        $this->post('/admin/categories', ['name' => '', 'type' => 'expense'])->assertSessionHasErrors('name');
        $this->post('/admin/categories', ['name' => 'Makanan', 'type' => 'income'])->assertSessionHasNoErrors();
        // Menyimpan ulang nama sendiri tetap boleh
        $this->put("/admin/categories/{$food->id}", ['name' => 'MAKANAN', 'type' => 'expense'])->assertSessionHasNoErrors();
        $this->assertSame(2, Category::count());
    }

    public function test_unused_category_can_be_changed_and_deleted(): void
    {
        $category = Category::create(['name' => 'Hadiah', 'type' => 'expense', 'is_fixed' => true]);

        $this->put("/admin/categories/{$category->id}", ['name' => 'Bonus', 'type' => 'income'])->assertSessionHasNoErrors();
        $this->assertSame(['Bonus', 'income', false], array_values($category->fresh()->only('name', 'type', 'is_fixed')));

        $this->get('/admin/categories')->assertSee('Hapus kategori Bonus');
        $this->delete("/admin/categories/{$category->id}")->assertSessionHas('status');
        $this->assertModelMissing($category);
    }

    public function test_category_used_by_a_transaction_is_protected(): void
    {
        $category = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        User::factory()->create()->transactions()->create([
            'category_id' => $category->id, 'type' => 'expense', 'amount' => 20000, 'transaction_date' => '2026-12-01',
        ]);

        $this->assertProtected($category);
        $this->get('/admin/categories')->assertSee('Makanan masih dipakai oleh user (1 transaksi), jadi tidak bisa dihapus.')->assertDontSee('Ya, hapus');
    }

    public function test_category_used_by_a_budget_is_protected(): void
    {
        $category = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        User::factory()->create()->budgets()->create(['month' => null, 'year' => null, 'amount' => 1000000])
            ->categoryBudgets()->create(['category_id' => $category->id, 'amount' => 500000]);

        $this->assertProtected($category);
    }

    public function test_users_cannot_manage_categories(): void
    {
        $category = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $this->actingAs(User::factory()->create());

        $this->post('/admin/categories', ['name' => 'Baru', 'type' => 'expense'])->assertForbidden();
        $this->put("/admin/categories/{$category->id}", ['name' => 'Baru', 'type' => 'expense'])->assertForbidden();
        $this->delete("/admin/categories/{$category->id}")->assertForbidden();
        $this->assertSame(['Makanan'], Category::pluck('name')->all());
    }

    // Tidak bisa dihapus atau diganti jenisnya, tetapi namanya tetap bisa diubah.
    private function assertProtected(Category $category): void
    {
        $this->delete("/admin/categories/{$category->id}")->assertSessionHas('error');
        $this->put("/admin/categories/{$category->id}", ['name' => 'Kuliner', 'type' => 'income'])
            ->assertSessionHasErrors(['type' => 'Jenis tidak bisa diubah karena kategori sudah digunakan.']);
        $this->get("/admin/categories/{$category->id}/edit")->assertOk()->assertSee('sudah digunakan');
        $this->put("/admin/categories/{$category->id}", ['name' => 'Kuliner', 'type' => 'expense'])->assertSessionHasNoErrors();
        $this->assertSame('Kuliner', $category->fresh()->name);
        $category->fresh()->update(['name' => 'Makanan']);
    }
}
