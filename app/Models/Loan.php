<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'loan_amount',
        'loan_type',
        'status',
    ];

    protected $casts = [
        'loan_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /** Sum of all payments made toward this loan. */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('payment_amount');
    }

    /** Remaining balance = loan amount - total paid. */
    public function getRemainingBalanceAttribute(): float
    {
        return round((float) $this->loan_amount - $this->total_paid, 2);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->remaining_balance <= 0;
    }
}
