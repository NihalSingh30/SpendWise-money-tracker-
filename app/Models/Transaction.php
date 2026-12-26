<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['category_id', 'type', 'amount', 'description', 'transaction_date'];

    protected $casts = [
        'amount' => 'integer',
        'transaction_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function signedAmount(): int
    {
        return $this->type === 'expense' ? -$this->amount : $this->amount;
    }
}
