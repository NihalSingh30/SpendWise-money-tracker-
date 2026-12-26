<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'type', 'is_fixed'];

    protected $casts = ['is_fixed' => 'boolean'];

    // Pemilik kategori pribadi. Kosong untuk kategori bawaan.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Teks di pilihan kategori. Penanda ini membedakan kategori pribadi yang namanya sama dengan kategori bawaan.
    public function optionLabel(): string
    {
        return $this->user_id ? "{$this->name} (pribadi)" : $this->name;
    }

    // Kategori bawaan ditambah kategori pribadi milik user ini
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

    // Kategori yang sudah dipakai tidak bisa dihapus dan jenisnya tidak bisa diubah.
    public function isUsed(): bool
    {
        return $this->transactions()->exists() || $this->categoryBudgets()->exists();
    }
}
