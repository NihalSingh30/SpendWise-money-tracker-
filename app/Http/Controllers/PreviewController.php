<?php

namespace App\Http\Controllers;

use App\Support\SpendWisePreview as Preview;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class PreviewController extends Controller
{
    private function data(Request $request): array
    {
        $data = $request->session()->get('preview', Preview::seed());
        $month = now('Asia/Jakarta')->format('Y-m');
        if ($data['budget_month'] !== $month) {
            $data['budget'] = $data['base_budget'];
            $data['allocations'] = $data['base_allocations'];
            $data['budget_month'] = $month;
        }
        $request->session()->put('preview', $data);
        return $data;
    }

    public function show(Request $request, string $page = 'landing')
    {
        $pages = ['landing', 'login', 'register', 'dashboard', 'transactions', 'transaction-create', 'transaction-edit', 'transaction-detail', 'budgets', 'analytics', 'spending-control', 'profile', 'admin', 'admin-users', 'admin-categories', 'admin-analytics'];
        abort_unless(in_array($page, $pages, true), 404);
        $data = $this->data($request);
        $stats = Preview::calculate($data);
        $categories = $data['categories'];
        $transactions = collect($data['transactions'])->sortByDesc('date')->sortByDesc(fn ($t, $id) => $t['date'].'-'.str_pad($id, 8, '0', STR_PAD_LEFT));
        $recent = $transactions->take(5);
        $filtered = $transactions
            ->filter(fn ($t) => !$request->filled('q') || str_contains(mb_strtolower($t['description']), mb_strtolower($request->string('q')->toString())))
            ->filter(fn ($t) => !$request->filled('type') || $t['type'] === $request->input('type'))
            ->filter(fn ($t) => !$request->filled('category') || $t['category'] == $request->input('category'))
            ->filter(fn ($t) => !$request->filled('date') || $t['date'] === $request->input('date'));
        if ($request->input('sort') === 'amount') $filtered = $filtered->sortByDesc('amount');
        $number = max(1, (int) $request->input('page', 1));
        $items = new LengthAwarePaginator($filtered->forPage($number, 8), $filtered->count(), 8, $number, ['path' => $request->url(), 'query' => $request->query()]);
        $id = (int) $request->input('id');
        $entry = $data['transactions'][$id] ?? null;
        if (in_array($page, ['transaction-edit', 'transaction-detail'], true)) abort_unless($entry, 404);
        $result = $request->session()->get('affordability');
        $template = match ($page) {
            'landing', 'login', 'register' => 'ui.public',
            'transaction-create', 'transaction-edit', 'transaction-detail' => 'ui.entry',
            'admin', 'admin-users', 'admin-categories', 'admin-analytics' => 'ui.admin',
            default => 'ui.'.$page,
        };
        return view($template, compact('page', 'data', 'stats', 'categories', 'recent', 'items', 'entry', 'id', 'result'));
    }

    public function action(Request $request, string $action)
    {
        $data = $this->data($request);
        $target = 'dashboard';
        $message = 'Perubahan demo tersimpan.';
        switch ($action) {
            case 'login':
            case 'register':
                $rules = ['email' => 'required|email', 'password' => 'required|min:8'];
                if ($action === 'register') $rules += ['name' => 'required|max:100', 'password' => 'required|min:8|confirmed'];
                $v = $request->validate($rules);
                if ($action === 'register') {
                    $data['name'] = $v['name'];
                    $data['transactions'] = [];
                    $data['budget'] = $data['base_budget'] = 0;
                    $data['allocations'] = $data['base_allocations'] = [];
                }
                $data['email'] = $v['email'];
                $message = 'Mode demo dibuka.';
                break;
            case 'logout':
                $data = Preview::seed(); $target = 'landing'; $message = 'Demo direset.'; break;
            case 'transaction-save':
                $v = $request->validate([
                    'id' => 'nullable|integer', 'type' => ['required', Rule::in(['income', 'expense'])],
                    'category' => ['required', 'integer', Rule::in(array_keys(array_filter($data['categories'], fn ($c) => $c['type'] === $request->input('type'))))],
                    'amount' => 'required|integer|min:1', 'date' => 'required|date|before_or_equal:'.now('Asia/Jakarta')->toDateString(),
                    'description' => 'nullable|string|max:200',
                ]);
                $id = $v['id'] ?? $data['next_id']++;
                if (isset($v['id'])) abort_unless(isset($data['transactions'][$id]), 404);
                unset($v['id']);
                $v['description'] ??= '';
                $data['transactions'][$id] = $v; $target = 'transactions'; break;
            case 'transaction-delete':
                $id = (int) $request->input('id');
                unset($data['transactions'][$id]); $target = 'transactions'; break;
            case 'budget-save':
                $v = $request->validate(['budget' => 'required|integer|min:1', 'scope' => 'required|in:month,ongoing', 'allocations' => 'nullable|array']);
                $alloc = [];
                foreach (($v['allocations'] ?? []) as $id => $amount) {
                    if ($amount === null || $amount === '') continue;
                    if (!isset($data['categories'][$id]) || $data['categories'][$id]['type'] !== 'expense' || !is_numeric($amount) || (int) $amount < 0) {
                        return back()->withErrors(['budget' => 'Alokasi kategori tidak valid.'])->withInput();
                    }
                    if ((int) $amount > 0) $alloc[$id] = (int) $amount;
                }
                if (array_sum($alloc) > $v['budget']) return back()->withErrors(['budget' => 'Total alokasi melebihi budget bulanan.'])->withInput();
                $data['budget'] = (int) $v['budget']; $data['allocations'] = $alloc;
                if ($v['scope'] === 'ongoing') { $data['base_budget'] = $data['budget']; $data['base_allocations'] = $alloc; }
                $target = 'budgets'; break;
            case 'affordability':
                $v = $request->validate(['item' => 'required|string|max:100', 'price' => 'required|integer|min:1']);
                $s = Preview::calculate($data); $price = (int) $v['price'];
                $result = $v + [
                    'status' => $s['free'] <= 0 || $price > $s['free'] ? 'Tidak aman' : ($price <= $s['leftToday'] ? 'Aman' : 'Pertimbangkan'),
                    'impact' => $s['remaining'] > 0 ? $price / $s['remaining'] * 100 : null,
                    'remaining' => $s['remaining'] - $price,
                    'limit' => intdiv(max($s['free'] + $s['spentToday'] - $price, 0), $s['days']),
                ];
                $request->session()->put('affordability', $result); $target = 'spending-control'; $message = 'Hasil pengecekan diperbarui.'; break;
            case 'profile-save':
                $v = $request->validate(['name' => 'required|string|max:100', 'email' => 'required|email']);
                $data['name'] = $v['name']; $data['email'] = $v['email']; $target = 'profile'; break;
            case 'password-demo':
                $request->validate(['password' => 'required|min:8|confirmed']);
                $target = 'profile'; $message = 'Form valid. Kata sandi demo tidak disimpan.'; break;
            case 'category-save':
                $v = $request->validate(['id' => 'nullable|integer', 'name' => 'required|string|max:60', 'type' => 'required|in:income,expense']);
                $id = $v['id'] ?? $data['next_id']++;
                if (isset($v['id']) && isset($data['categories'][$id])) {
                    $v['type'] = $data['categories'][$id]['type'];
                }
                foreach ($data['categories'] as $key => $c) {
                    if ($key != $id && $c['type'] === $v['type'] && mb_strtolower($c['name']) === mb_strtolower($v['name']))
                        return back()->withErrors(['name' => 'Kategori sudah ada untuk jenis ini.'])->withInput();
                }
                $data['categories'][$id] = ['name' => $v['name'], 'type' => $v['type'], 'fixed' => $v['type'] === 'expense' && $request->boolean('fixed')];
                $target = 'admin-categories'; break;
            case 'category-delete':
                $id = (int) $request->input('id');
                foreach ($data['transactions'] as $t) if ($t['category'] == $id) return back()->withErrors(['name' => 'Kategori sudah dipakai transaksi.']);
                if (isset($data['allocations'][$id]) || isset($data['base_allocations'][$id])) return back()->withErrors(['name' => 'Kategori sudah dipakai budget.']);
                unset($data['categories'][$id]); $target = 'admin-categories'; break;
            default: abort(404);
        }
        $request->session()->put('preview', $data);
        return redirect(Preview::url($target))->with('notice', $message);
    }
}
