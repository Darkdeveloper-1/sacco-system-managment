<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $primaryKey = 'loan_id';

    protected $fillable = [
        'member_id',
        'amount',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class, 'loan_id', 'loan_id');
    }

    public function totalRepaid(): float
    {
        return (float) $this->repayments()->sum('amount');
    }

    public function outstandingBalance(): float
    {
        return max(0, (float) $this->amount - $this->totalRepaid());
    }

    public function isFullyRepaid(): bool
    {
        return $this->outstandingBalance() <= 0;
    }
}
