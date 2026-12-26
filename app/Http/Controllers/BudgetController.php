<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Services\BudgetSummary;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $budget = $request->user()->currentBudget();

        // Belum pernah mengatur budget: halaman langsung menampilkan form.
        if (! $budget) {
            return view('budgets.form', ['budget' => new Budget, 'scope' => 'onward']);
        }

        $summary = BudgetSummary::for($budget);
        $defaultBudget = $request->user()->defaultBudget();

        return view('budgets.index', compact('budget', 'summary', 'defaultBudget'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $budget = $request->user()->currentBudget()
            ?? $request->user()->budgets()->createOrFirst(['month' => now()->month, 'year' => now()->year], ['amount' => $data['amount']]);

        return $this->save($budget, $data);
    }

    public function edit(Request $request, string $id)
    {
        $budget = $request->user()->budgets()->current()->findOrFail($id);
        $scope = $budget->suggestedScope();

        return view('budgets.form', compact('budget', 'scope'));
    }

    public function update(Request $request, string $id)
    {
        $budget = $request->user()->budgets()->current()->findOrFail($id);

        return $this->save($budget, $this->validated($request));
    }

    private function save(Budget $budget, array $data)
    {
        $budget->applyTo($data['scope'], fn (Budget $target) => $target->changeAmount($data['amount']));

        return redirect()->route('budgets.index')->with('status', 'Budget bulanan sudah disimpan.');
    }

    private function validated(Request $request): array
    {
        $this->plainAmount($request);

        return $request->validate([
            'amount' => 'bail|required|integer|min:1|max:999999999999',
            'scope' => 'required|in:month,onward',
        ]);
    }
}
