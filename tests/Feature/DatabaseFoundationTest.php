<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_seeder_is_complete_and_safe_to_rerun(): void
    {
        $this->seed(CategorySeeder::class);
        Category::where('name', 'Hiburan')->update(['is_fixed' => true]);
        $this->seed(CategorySeeder::class);

        $this->assertSame(8, Category::where('type', 'expense')->count());
        $this->assertSame(4, Category::where('type', 'income')->count());
        $this->assertTrue(Category::firstWhere('name', 'Tagihan')->is_fixed);
        $this->assertTrue(Category::firstWhere('name', 'Hiburan')->is_fixed);
        $this->assertFalse(Category::firstWhere('name', 'Makanan')->is_fixed);
    }

    public function test_admin_seeder_creates_admin_from_config(): void
    {
        config(['spendwise.admin' => ['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'rahasia-test']]);
        $this->seed(AdminSeeder::class);

        $admin = User::firstWhere('email', 'admin@example.com');
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('rahasia-test', $admin->password));
    }

    public function test_admin_seeder_skips_when_not_configured(): void
    {
        config(['spendwise.admin' => ['name' => 'Admin', 'email' => null, 'password' => null]]);
        $this->seed(AdminSeeder::class);

        $this->assertSame(0, User::count());
    }

    public function test_role_defaults_to_user_and_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'Raka', 'email' => 'raka@example.com', 'password' => 'rahasia-test', 'role' => 'admin']);

        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_used_category_cannot_be_deleted(): void
    {
        [$user, $category] = $this->userAndCategory();
        $user->transactions()->create([
            'category_id' => $category->id, 'type' => 'expense', 'amount' => 25000, 'transaction_date' => '2026-12-01',
        ]);

        $this->expectException(QueryException::class);
        $category->delete();
    }

    public function test_user_has_one_budget_per_month(): void
    {
        [$user] = $this->userAndCategory();
        $user->budgets()->create(['amount' => 2000000, 'month' => 12, 'year' => 2026]);
        $user->budgets()->create(['amount' => 2000000, 'month' => 1, 'year' => 2027]);

        $this->expectException(QueryException::class);
        $user->budgets()->create(['amount' => 3000000, 'month' => 12, 'year' => 2026]);
    }

    public function test_user_has_one_default_budget(): void
    {
        [$user] = $this->userAndCategory();
        $user->budgets()->create(['amount' => 2000000]);
        User::factory()->create()->budgets()->create(['amount' => 1500000]);

        $this->expectException(QueryException::class);
        $user->budgets()->create(['amount' => 3000000]);
    }

    public function test_deleting_budget_removes_its_category_budgets(): void
    {
        [$user, $category] = $this->userAndCategory();
        $budget = $user->budgets()->create(['amount' => 2000000]);
        $budget->categoryBudgets()->create(['category_id' => $category->id, 'amount' => 800000]);

        $budget->delete();

        $this->assertDatabaseCount('category_budgets', 0);
        $this->assertModelExists($category);
    }

    private function userAndCategory(): array
    {
        return [
            User::factory()->create(),
            Category::create(['name' => 'Makanan', 'type' => 'expense']),
        ];
    }
}
