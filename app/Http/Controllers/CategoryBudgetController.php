<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\CategoryBudget;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryBudgetController extends Controller
{
    public function create(Request $request, string $budgetId)
    {
        $budget = $this->findBudget($request, $budgetId);
        $categoryBudget = new CategoryBudget;
        $scope = $budget->suggestedScope();
        $selected = $request->integer('category'); // Dari tombol "Beri budget"

        // Kategori yang sudah punya budget tidak ditawarkan lagi.
        $categories = Category::availableTo($request->user()->id)
            ->where('type', 'expense')
            ->whereNotIn('id', $budget->categoryBudgets()->select('category_id'))
            ->orderBy('id')->get();

        return view('budgets.category-form', compact('budget', 'categoryBudget', 'categories', 'scope', 'selected'));
    }

    public function store(Request $request, string $budgetId)
    {
        $budget = $this->findBudget($request, $budgetId);

        // Kategori harus pengeluaran, bawaan atau milik user ini, dan belum punya budget bulan ini.
        $data = $this->validated($request, [
            'category_id' => [
                'bail', 'required', 'integer',
                Rule::exists('categories', 'id')->where('type', 'expense')
                    ->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $request->user()->id)),
                Rule::unique('category_budgets')->where('budget_id', $budget->id),
            ],
        ]);

        return $this->save($budget, (int) $data['category_id'], $data);
    }

    public function edit(Request $request, string $id)
    {
        $categoryBudget = $this->findCategoryBudget($request, $id);
        $budget = $categoryBudget->budget;
        $scope = $budget->suggestedScope();

        return view('budgets.category-form', compact('budget', 'categoryBudget', 'scope'));
    }

    public function update(Request $request, string $id)
    {
        $categoryBudget = $this->findCategoryBudget($request, $id);

        return $this->save($categoryBudget->budget, $categoryBudget->category_id, $this->validated($request));
    }

    public function destroy(Request $request, string $id)
    {
        $categoryBudget = $this->findCategoryBudget($request, $id);
        $data = $request->validate(['scope' => 'required|in:month,onward']);

        $categoryBudget->budget->applyTo($data['scope'], fn (Budget $target) => $target->categoryBudgets()
            ->where('category_id', $categoryBudget->category_id)->delete());

        return redirect()->route('budgets.index')->with('status', "Budget {$categoryBudget->category->name} sudah dihapus.");
    }

    // Dicari lewat user yang login dan hanya bulan ini. Selain itu dianggap tidak ada (404).
    private function findBudget(Request $request, string $id): Budget
    {
        return $request->user()->budgets()->current()->findOrFail($id);
    }

    private function findCategoryBudget(Request $request, string $id): CategoryBudget
    {
        return CategoryBudget::with('category', 'budget')
            ->whereIn('budget_id', $request->user()->budgets()->current()->select('id'))
            ->findOrFail($id);
    }

    private function save(Budget $budget, int $categoryId, array $data)
    {
        $budget->applyTo($data['scope'], fn (Budget $target) => $target->setCategory($categoryId, $data['amount']));

        return redirect()->route('budgets.index')->with('status', 'Budget '.Category::find($categoryId)->name.' sudah disimpan.');
    }

    private function validated(Request $request, array $extraRules = []): array
    {
        $this->plainAmount($request);

        return $request->validate($extraRules + [
            'amount' => 'bail|required|integer|min:1|max:999999999999',
            'scope' => 'required|in:month,onward',
        ]);
    }
}
