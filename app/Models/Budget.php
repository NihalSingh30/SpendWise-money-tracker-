<?php

namespace App\Models;

use App\Support\Rupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Budget extends Model
{
    protected $fillable = ['amount', 'month', 'year'];

    protected $casts = [
        'amount' => 'integer',
        'month' => 'integer',
        'year' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categoryBudgets()
    {
        return $this->hasMany(CategoryBudget::class);
    }

    public function scopeCurrent($query)
    {
        $query->where('month', now()->month)->where('year', now()->year);
    }

    public function copyTo(?int $month, ?int $year): Budget
    {
        return DB::transaction(function () use ($month, $year) {
            $copy = $this->user->budgets()->createOrFirst(['month' => $month, 'year' => $year], ['amount' => $this->amount]);

            if ($copy->wasRecentlyCreated) {
                $copy->categoryBudgets()->createMany($this->categoryBudgets()->get(['category_id', 'amount'])->toArray());
            }

            return $copy;
        });
    }

    public function applyTo(string $scope, callable $change): void
    {
        DB::transaction(function () use ($scope, $change) {
            $change($this);

            if ($scope === 'onward') {
                $default = $this->user->defaultBudget();
                $default ? $change($default) : $this->copyTo(null, null);
            }
        });
    }

    public function suggestedScope(): string
    {
        $default = $this->user->defaultBudget();

        return $default && $default->amount !== $this->amount ? 'month' : 'onward';
    }

    public function changeAmount(int $amount): void
    {
        $this->lock();
        $allocated = (int) $this->categoryBudgets()->sum('amount');

        if ($amount < $allocated) {
            throw ValidationException::withMessages([
                'amount' => "{$this->label()} minimal ".Rupiah::format($allocated).', sesuai total budget kategorinya.',
            ]);
        }

        $this->update(['amount' => $amount]);
    }

    public function setCategory(int $categoryId, int $amount): void
    {
        $this->lock();
        $available = $this->amount - (int) $this->categoryBudgets()->where('category_id', '!=', $categoryId)->sum('amount');

        if ($amount > $available) {
            throw ValidationException::withMessages([
                'amount' => "{$this->label()} hanya bisa dibagi ".Rupiah::format($available).' lagi untuk kategori ini.',
            ]);
        }

        $this->categoryBudgets()->updateOrCreate(['category_id' => $categoryId], ['amount' => $amount]);
    }

    private function lock(): void
    {
        self::whereKey($this->id)->lockForUpdate()->first();
        $this->refresh();
    }

    private function label(): string
    {
        return $this->month ? 'Budget bulan ini' : 'Budget pokok';
    }
}
