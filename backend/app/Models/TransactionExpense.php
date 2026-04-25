<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionExpense extends Model
{
    protected $fillable = [
        'transaction_id', 'expense_type', 'amount_try',
        'currency_original', 'amount_original', 'paid_to', 'description', 'expense_date',
    ];

    protected $casts = ['expense_date' => 'date'];

    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
}
