<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonthlyBudget extends Model
{
    protected $fillable = [
        'user_id',
        'month',
        'year',
        'deposited_amount'
    ];

    protected $casts = [
        'deposited_amount' => 'decimal:2',
        'month' => 'integer',
        'year' => 'integer'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTotalExpensesAttribute(): float
    {
        return Situation::where('user_id', $this->user_id)
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->sum('amount');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return $this->deposited_amount - $this->total_expenses;
    }
}
