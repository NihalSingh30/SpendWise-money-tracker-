<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Dipakai di dua tempat:
// - /admin/categories: admin mengelola kategori bawaan (user_id kosong)
// - /categories: user mengelola kategori pribadinya (user_id miliknya)
class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = $this->owned($request)->withCount(['transactions', 'categoryBudgets'])
            ->orderBy('type')->orderBy('id')->get();

        // User juga melihat kategori bawaan, tetapi tidak bisa mengubahnya.
        $defaults = $request->user()->isAdmin()
            ? collect()
            : Category::whereNull('user_id')->orderBy('id')->get()->groupBy('type');

        return $this->page($request, 'categories.index', compact('categories', 'defaults'));
    }

    public function create(Request $request)
    {
        $category = new Category(['type' => 'expense']);
        $isUsed = false;

        return $this->page($request, 'categories.form', compact('category', 'isUsed'));
    }

    public function store(Request $request)
    {
        $category = new Category($this->validated($request, new Category));
        $category->user_id = $this->ownerId($request);
        $category->save();

        return $this->toIndex($request)->with('status', 'Kategori berhasil ditambahkan.');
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

        return $this->toIndex($request)->with('status', 'Kategori berhasil diubah.');
    }

    public function destroy(Request $request, string $id)
    {
        $category = $this->owned($request)->findOrFail($id);

        if ($category->isUsed()) {
            return $this->toIndex($request)
                ->with('error', "Kategori {$category->name} masih digunakan, jadi tidak bisa dihapus.");
        }

        $category->delete();

        return $this->toIndex($request)->with('status', 'Kategori berhasil dihapus.');
    }

    private function ownerId(Request $request): ?int
    {
        return $request->user()->isAdmin() ? null : $request->user()->id;
    }

    // Hanya kategori yang boleh diubah oleh akun ini. Selain itu dianggap tidak ada (404).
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
        // Jenis dikunci setelah dipakai, supaya transaksi lama tetap cocok dengan kategorinya.
        $isLocked = $category->exists && $category->isUsed();

        $data = $request->validate([
            'type' => ['bail', 'required', Rule::in($isLocked ? [$category->type] : ['income', 'expense'])],
            'name' => ['bail', 'required', 'string', 'max:50', function ($attribute, $value, $fail) use ($request, $category) {
                // Nama user juga tidak boleh sama dengan kategori bawaan. "makanan" dan "Makanan" dianggap sama.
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

        // Penanda pengeluaran tetap hanya berlaku untuk pengeluaran.
        $data['is_fixed'] = $data['type'] === 'expense' && $request->boolean('is_fixed');

        return $data;
    }
}
