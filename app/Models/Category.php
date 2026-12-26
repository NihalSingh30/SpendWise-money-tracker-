<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'type', 'is_fixed'];

    protected $casts = ['is_fixed' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function optionLabel(): string
    {
        return $this->user_id ? "{$this->name} (pribadi)" : $this->name;
    }

    public function scopeAvailableTo($query, ?int $userId)
    {
        $query->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $userId));
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function categoryBudgets()
    {
        return $this->hasMany(CategoryBudget::class);
    }

    public function isUsed(): bool
    {
        return $this->transactions()->exists() || $this->categoryBudgets()->exists();
    }
}
