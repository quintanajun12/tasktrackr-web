<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'payment_amount',
        'payment_date',
        'payment_method',
    ];

    protected $casts = [
        'payment_amount' => 'decimal:2',
        'payment_date'   => 'date',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
