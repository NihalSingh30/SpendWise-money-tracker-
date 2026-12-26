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
}
