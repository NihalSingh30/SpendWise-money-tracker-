<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\CategoryBudget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $food;

    private Category $fun;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-11-16 10:00:00');
        $this->user = User::factory()->create();
        $this->food = Category::create(['name' => 'Makanan', 'type' => 'expense']);
        $this->fun = Category::create(['name' => 'Hiburan', 'type' => 'expense']);
        $this->actingAs($this->user);
    }

    public function test_user_without_budget_is_asked_to_set_one(): void
    {
        $this->get('/budgets')->assertOk()->assertSee('Budget sebulan');
        $this->get('/dashboard')->assertOk()->assertSee('Atur budget dulu')->assertSee('Saldo');
        $this->get('/spending-control')->assertOk()->assertSee('Atur budget dulu');

        $this->assertDatabaseCount('budgets', 0);
    }

    public function test_budget_for_this_month_only(): void
    {
        $this->post('/budgets', ['amount' => '2.000.000', 'scope' => 'month'])->assertRedirect(route('budgets.index'));

        $budget = $this->user->budgets()->sole();
        $this->assertSame([2000000, 11, 2026], [$budget->amount, $budget->month, $budget->year]);
        $this->get('/budgets')->assertSee('Budget November 2026')->assertSee('hanya untuk bulan ini');

        $this->travelTo('2026-12-01 08:00:00');
        $this->get('/budgets')->assertSee('Atur budget');
        $this->assertDatabaseCount('budgets', 1);
    }

    public function test_default_budget_is_copied_to_a_new_month_once(): void
    {
        $this->setBudget(2000000, 'onward');
        $this->setCategory($this->food, 800000, 'onward');

        $this->travelTo('2027-01-01 08:00:00');
        $this->get('/dashboard')->assertOk();
        $this->get('/budgets')->assertOk()->assertSee('Budget Januari 2027')->assertSee('Rp800.000');

        // Budget pokok, November, dan Januari
        $this->assertDatabaseCount('budgets', 3);
        $this->assertDatabaseCount('category_budgets', 3);
        $this->assertSame([[$this->food->id, 800000]], $this->split($this->user->currentBudget()));
    }

    public function test_month_only_change_goes_back_to_the_default_next_month(): void
    {
        $this->setBudget(2000000, 'onward');
        $this->put('/budgets/'.$this->user->currentBudget()->id, ['amount' => '3000000', 'scope' => 'month'])->assertSessionHasNoErrors();
        $this->setCategory($this->food, 500000, 'month');

        $this->assertSame(3000000, $this->user->currentBudget()->amount);
        $this->travelTo('2026-12-01 08:00:00');
        $this->assertSame(2000000, $this->user->currentBudget()->amount);
        $this->assertSame([], $this->split($this->user->currentBudget()));
    }

    public function test_past_months_do_not_change(): void
    {
        $this->setBudget(2000000, 'onward');
        $november = $this->user->currentBudget();

        $this->travelTo('2026-12-05 08:00:00');
        $this->setBudget(2500000, 'onward');

        $this->assertSame(2000000, $november->fresh()->amount);
        $this->assertSame(2500000, $this->user->currentBudget()->amount);
        $this->assertSame(2500000, $this->user->defaultBudget()->amount);
        $this->get("/budgets/{$november->id}/edit")->assertNotFound();
        $this->put("/budgets/{$november->id}", ['amount' => '1', 'scope' => 'month'])->assertNotFound();
    }

    public function test_saving_the_first_budget_twice_keeps_one_budget(): void
    {
        $this->setBudget(2000000, 'month');
        $this->setBudget(2100000, 'month');

        $this->assertSame(2100000, $this->user->budgets()->sole()->amount);
    }

    public function test_invalid_budget_is_rejected(): void
    {
        foreach (['0', '-1', '', 'abc', '1000000000000', '10.5'] as $amount) {
            $this->post('/budgets', ['amount' => $amount, 'scope' => 'month'])->assertSessionHasErrors('amount');
        }
        $this->post('/budgets', ['amount' => '1000', 'scope' => 'selamanya'])->assertSessionHasErrors('scope');

        $this->assertDatabaseCount('budgets', 0);
    }

    public function test_category_total_cannot_exceed_the_monthly_budget(): void
    {
        $this->setBudget(1000000, 'onward');
        $this->setCategory($this->food, 700000, 'onward');

        $url = '/budgets/'.$this->user->currentBudget()->id;
        $this->post("$url/categories", ['category_id' => $this->fun->id, 'amount' => '300001', 'scope' => 'onward'])
            ->assertSessionHasErrors(['amount' => 'Budget bulan ini hanya bisa dibagi Rp300.000 lagi untuk kategori ini.']);
        $this->post("$url/categories", ['category_id' => $this->fun->id, 'amount' => '300000', 'scope' => 'onward'])->assertSessionHasNoErrors();

        $this->put($url, ['amount' => '999999', 'scope' => 'month'])
            ->assertSessionHasErrors(['amount' => 'Budget bulan ini minimal Rp1.000.000, sesuai total budget kategorinya.']);
        $this->assertSame(1000000, $this->user->currentBudget()->amount);
    }

    public function test_nothing_is_saved_when_the_default_budget_is_too_small(): void
    {
        $this->setBudget(1000000, 'onward');
        $this->setBudget(3000000, 'month');

        $this->post('/budgets/'.$this->user->currentBudget()->id.'/categories', ['category_id' => $this->food->id, 'amount' => '2000000', 'scope' => 'onward'])
            ->assertSessionHasErrors(['amount' => 'Budget pokok hanya bisa dibagi Rp1.000.000 lagi untuk kategori ini.']);

        $this->assertDatabaseCount('category_budgets', 0);
    }

    public function test_category_budget_can_be_changed_and_deleted(): void
    {
        $this->setBudget(1000000, 'onward');
        $this->setCategory($this->food, 700000, 'onward');
        $id = $this->user->currentBudget()->categoryBudgets()->sole()->id;

        $this->get("/category-budgets/{$id}/edit")->assertOk()->assertSee('Ubah budget Makanan')->assertSee('700.000');
        $this->put("/category-budgets/{$id}", ['amount' => '1.000.000', 'scope' => 'month'])->assertSessionHasNoErrors();
        $this->assertSame([[$this->food->id, 1000000]], $this->split($this->user->currentBudget()));
        $this->assertSame([[$this->food->id, 700000]], $this->split($this->user->defaultBudget()));

        $this->delete("/category-budgets/{$id}", ['scope' => 'onward'])->assertRedirect(route('budgets.index'));
        $this->assertDatabaseCount('category_budgets', 0);
    }

    public function test_only_available_expense_categories_can_have_a_budget(): void
    {
        $this->setBudget(1000000, 'month');
        $income = Category::create(['name' => 'Gaji', 'type' => 'income']);
        $friendCategory = User::factory()->create()->categories()->create(['name' => 'Rahasia', 'type' => 'expense']);
        $url = '/budgets/'.$this->user->currentBudget()->id.'/categories';

        $this->get("$url/create")->assertOk()->assertSee('Makanan')->assertDontSee('Gaji')->assertDontSee('Rahasia');
        foreach ([$income->id, $friendCategory->id, 999999, ''] as $id) {
            $this->post($url, ['category_id' => $id, 'amount' => '1000', 'scope' => 'month'])->assertSessionHasErrors('category_id');
        }

        $this->setCategory($this->food, 1000, 'month');
        $this->post($url, ['category_id' => $this->food->id, 'amount' => '2000', 'scope' => 'month'])
            ->assertSessionHasErrors(['category_id' => 'Kategori ini sudah punya budget bulan ini.']);
        $this->get("$url/create")->assertDontSee('Makanan');
    }

    public function test_other_users_budgets_are_not_found(): void
    {
        $this->setBudget(1000000, 'month');
        $this->setCategory($this->food, 1000, 'month');
        $budget = $this->user->currentBudget();
        $categoryBudget = CategoryBudget::sole();
        $input = ['category_id' => $this->fun->id, 'amount' => '5', 'scope' => 'month'];

        $this->actingAs(User::factory()->create());
        $this->get("/budgets/{$budget->id}/edit")->assertNotFound();
        $this->put("/budgets/{$budget->id}", $input)->assertNotFound();
        $this->get("/budgets/{$budget->id}/categories/create")->assertNotFound();
        $this->post("/budgets/{$budget->id}/categories", $input)->assertNotFound();
        $this->get("/category-budgets/{$categoryBudget->id}/edit")->assertNotFound();
        $this->put("/category-budgets/{$categoryBudget->id}", $input)->assertNotFound();
        $this->delete("/category-budgets/{$categoryBudget->id}", $input)->assertNotFound();

        $this->assertSame([1000000, 1000], [$budget->fresh()->amount, $categoryBudget->fresh()->amount]);
    }

    private function setBudget(int $amount, string $scope): void
    {
        $this->post('/budgets', compact('amount', 'scope'))->assertSessionHasNoErrors();
    }

    private function setCategory(Category $category, int $amount, string $scope): void
    {
        $this->post('/budgets/'.$this->user->currentBudget()->id.'/categories', ['category_id' => $category->id, 'amount' => $amount, 'scope' => $scope])
            ->assertSessionHasNoErrors();
    }

    private function split(Budget $budget): array
    {
        return $budget->categoryBudgets()->get()->map(fn ($item) => [$item->category_id, $item->amount])->all();
    }
}
