<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = $this->owned($request)->withCount(['transactions', 'categoryBudgets'])
            ->orderBy('type')->orderBy('id')->get();

        $defaults = $request->user()->isAdmin()
            ? collect()
            : Category::whereNull('user_id')->orderBy('id')->get()->groupBy('type');

        return $this->page($request, 'categories.index', compact('categories', 'defaults'));
    }

    public function create(Request $request)
    {
        $category = new Category(['type' => $request->input('type') === 'income' ? 'income' : 'expense']);
        $isUsed = false;
        $backUrl = $this->returnUrl($request);

        return $this->page($request, 'categories.form', compact('category', 'isUsed', 'backUrl'));
    }

    public function store(Request $request)
    {
        if ($request->input('from') === 'budget') {
            $request->merge(['type' => 'expense']);
        }

        $category = new Category($this->validated($request, new Category));
        $category->user_id = $this->ownerId($request);
        $category->save();

        if ($backUrl = $this->returnUrl($request, $category)) {
            return redirect()->to($backUrl)
                ->with('status', "Kategori {$category->name} sudah dibuat dan dipilih. Lanjutkan isiannya.");
        }

        return $this->toIndex($request)->with('status', "Kategori {$category->name} sudah ditambahkan.");
    }

    public function edit(Request $request, string $id)
    {
        $category = $this->owned($request)->findOrFail($id);
        $isUsed = $category->isUsed();

        return $this->page($request, 'categories.form', compact('category', 'isUsed'));
    }

    public function update(Request $request, string $id)
    {
        $category = $this->owned($request)->findOrFail($id);
        $category->update($this->validated($request, $category));

        return $this->toIndex($request)->with('status', 'Kategori sudah diubah.');
    }

    public function destroy(Request $request, string $id)
    {
        $category = $this->owned($request)->findOrFail($id);

        if ($category->isUsed()) {
            return $this->toIndex($request)
                ->with('error', "Kategori {$category->name} masih digunakan, jadi tidak bisa dihapus.");
        }

        $category->delete();

        return $this->toIndex($request)->with('status', 'Kategori sudah dihapus.');
    }

    private function returnUrl(Request $request, ?Category $category = null): ?string
    {
        $from = $request->input('from');
        $query = $category ? ['category' => $category->id] : [];

        if ($request->user()->isAdmin() || ! is_string($from)) {
            return null;
        }
        if ($from === 'budget' && $budget = $request->user()->currentBudget()) {
            return route('budgets.categories.create', ['budget' => $budget] + $query);
        }
        if ($from === 'transaction') {
            return route('transactions.create', $query);
        }
        if (preg_match('/^transaction-(\d{1,18})$/', $from, $match)) {
            return route('transactions.edit', ['transaction' => $match[1]] + $query);
        }

        return null;
    }

    private function ownerId(Request $request): ?int
    {
        return $request->user()->isAdmin() ? null : $request->user()->id;
    }

    private function owned(Request $request)
    {
        return Category::where('user_id', $this->ownerId($request));
    }

    private function routePrefix(Request $request): string
    {
        return $request->user()->isAdmin() ? 'admin.categories' : 'categories';
    }

    private function page(Request $request, string $view, array $data)
    {
        return view($view, $data + ['routePrefix' => $this->routePrefix($request)]);
    }

    private function toIndex(Request $request)
    {
        return redirect()->route($this->routePrefix($request).'.index');
    }

    private function validated(Request $request, Category $category): array
    {
        $isLocked = $category->exists && $category->isUsed();

        $data = $request->validate([
            'type' => ['bail', 'required', Rule::in($isLocked ? [$category->type] : ['income', 'expense'])],
            'name' => ['bail', 'required', 'string', 'max:50', function ($attribute, $value, $fail) use ($request, $category) {
                $isTaken = Category::availableTo($this->ownerId($request))
                    ->where('type', $request->input('type'))
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($value)])
                    ->whereKeyNot($category->id ?? 0)
                    ->exists();

                if ($isTaken) {
                    $fail('Kategori dengan nama dan jenis ini sudah ada.');
                }
            }],
        ], $isLocked ? ['type.in' => 'Jenis tidak bisa diubah karena kategori sudah digunakan.'] : []);

        $data['is_fixed'] = $data['type'] === 'expense' && $request->boolean('is_fixed');

        return $data;
    }
}
