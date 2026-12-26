<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    private const SORTS = [
        'newest' => ['transaction_date', 'desc'],
        'oldest' => ['transaction_date', 'asc'],
        'highest' => ['amount', 'desc'],
        'lowest' => ['amount', 'asc'],
    ];

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'newest'];

        $transactions = $request->user()->transactions()
            ->withAggregate('category', 'name')
            ->when($filters['q'] ?? null, function ($query, $q) {
                $keyword = '%'.addcslashes($q, '\\%_').'%';

                $query->where(fn ($query) => $query->whereLike('description', $keyword)
                    ->orWhereHas('category', fn ($query) => $query->whereLike('name', $keyword)));
            })
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['category_id'] ?? null, fn ($query, $id) => $query->where('category_id', $id))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('transaction_date', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('transaction_date', '<=', $to))
            ->orderBy($column, $direction)
            ->orderBy('id', $direction)
            ->paginate(15)
            ->withQueryString();

        if ($transactions->isEmpty() && $transactions->total() > 0) {
            return redirect()->to($transactions->url($transactions->lastPage()))->with('status', session('status'));
        }

        $this->rememberView($request, 'list');

        $categories = $this->categories($request);
        $isFiltered = collect($filters)->except('sort')->filter()->isNotEmpty();

        return view('transactions.index', compact('transactions', 'categories', 'filters', 'isFiltered'));
    }

    public function calendar(Request $request)
    {
        $date = $this->pastDate($request->query('date'), 'Y-m-d');
        $month = ($date ?? $this->pastDate($request->query('month'), 'Y-m') ?? CarbonImmutable::today())->startOfMonth();

        if ($month->isCurrentMonth()) {
            $date ??= CarbonImmutable::today();
        }

        $days = $request->user()->transactions()
            ->whereDate('transaction_date', '>=', $month)
            ->whereDate('transaction_date', '<=', $month->endOfMonth())
            ->groupBy('transaction_date', 'type')
            ->selectRaw('transaction_date, type, SUM(amount) AS total')
            ->get()
            ->groupBy(fn ($row) => $row->transaction_date->day)
            ->map(fn ($rows) => $rows->pluck('total', 'type')->map(fn ($total) => (int) $total));

        $transactions = $date
            ? $request->user()->transactions()->withAggregate('category', 'name')->whereDate('transaction_date', $date)->latest('id')->get()
            : collect();

        $this->rememberView($request, 'calendar');

        return view('transactions.calendar', compact('month', 'date', 'days', 'transactions'));
    }

    public function create(Request $request)
    {
        $transaction = new Transaction([
            'type' => 'expense',
            'transaction_date' => $this->pastDate($request->query('date'), 'Y-m-d') ?? today(),
        ]);
        $categories = $this->categories($request);
        $this->selectNewCategory($request, $transaction, $categories);

        return view('transactions.form', compact('transaction', 'categories'));
    }

    public function store(Request $request)
    {
        $transaction = $request->user()->transactions()->create($this->validated($request));

        $url = $request->session()->get('transactions_view') === 'list'
            ? route('transactions.index')
            : route('transactions.calendar', ['date' => $transaction->transaction_date->toDateString()]);

        return redirect()->to($url)->with('status', 'Transaksi sudah dicatat.');
    }

    public function show(Request $request, string $id)
    {
        $transaction = $this->findOwn($request, $id);

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Request $request, string $id)
    {
        $transaction = $this->findOwn($request, $id);
        $categories = $this->categories($request);
        $this->selectNewCategory($request, $transaction, $categories);

        return view('transactions.form', compact('transaction', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $this->findOwn($request, $id)->update($this->validated($request));

        return $this->toList($request)->with('status', 'Transaksi sudah diubah.');
    }

    public function destroy(Request $request, string $id)
    {
        $this->findOwn($request, $id)->delete();

        return $this->toList($request)->with('status', 'Transaksi sudah dihapus.');
    }

    private function findOwn(Request $request, string $id): Transaction
    {
        return $request->user()->transactions()->withAggregate('category', 'name')->findOrFail($id);
    }

    private function rememberView(Request $request, string $view): void
    {
        $request->session()->put(['transactions_url' => $request->fullUrl(), 'transactions_view' => $view]);
    }

    private function pastDate(mixed $value, string $format): ?CarbonImmutable
    {
        $rule = "bail|required|string|date_format:{$format}|after_or_equal:2000-01-01|before_or_equal:today";

        return Validator::make(['value' => $value], ['value' => $rule])->passes()
            ? CarbonImmutable::createFromFormat("!{$format}", $value)
            : null;
    }

    private function toList(Request $request)
    {
        return redirect()->to($request->session()->get('transactions_url', route('transactions.calendar')));
    }

    private function categories(Request $request)
    {
        return Category::availableTo($request->user()->id)->orderBy('id')->get()->groupBy('type');
    }

    private function selectNewCategory(Request $request, Transaction $transaction, Collection $categories): void
    {
        if ($category = $categories->flatten()->firstWhere('id', $request->integer('category'))) {
            $transaction->category_id = $category->id;
            $transaction->type = $category->type;
        }
    }

    private function validated(Request $request): array
    {
        $this->plainAmount($request);

        $isAvailable = Rule::exists('categories', 'id')
            ->where('type', $request->input('type'))
            ->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $request->user()->id));

        return $request->validate([
            'type' => 'required|in:income,expense',
            'category_id' => ['bail', 'required', 'integer', $isAvailable],
            'amount' => 'bail|required|integer|min:1|max:999999999999',
            'transaction_date' => 'bail|required|date_format:Y-m-d|after_or_equal:2000-01-01|before_or_equal:today',
            'description' => 'nullable|string|max:255',
        ]);
    }

    private function filters(Request $request): array
    {
        $rules = [
            'q' => 'nullable|string|max:255',
            'type' => 'nullable|in:income,expense',
            'category_id' => 'nullable|integer',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d',
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
        ];

        return Validator::make($request->only(array_keys($rules)), $rules)->valid();
    }
}
