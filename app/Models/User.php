<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Sama dengan nilai awal di database, supaya akun baru langsung punya role.
    protected $attributes = ['role' => 'user'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Kategori pribadi, tidak termasuk kategori bawaan
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function defaultBudget(): ?Budget
    {
        return $this->budgets()->whereNull('month')->first();
    }

    // Budget bulan ini. Di bulan baru, budget pokok disalin otomatis. Kosong kalau user belum pernah mengatur.
    public function currentBudget(): ?Budget
    {
        return $this->budgets()->current()->first()
            ?? $this->defaultBudget()?->copyTo(now()->month, now()->year);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Halaman pertama setelah login
    public function homeRoute(): string
    {
        return $this->isAdmin() ? 'admin.dashboard' : 'dashboard';
    }

    // Dua huruf untuk avatar, misalnya "Raka Aditya" menjadi RA
    public function initials(): string
    {
        $words = array_slice(preg_split('/\s+/', trim($this->name)), 0, 2);

        return mb_strtoupper(implode('', array_map(fn ($word) => mb_substr($word, 0, 1), $words)));
    }
}
