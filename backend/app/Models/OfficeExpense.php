<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficeExpense extends Model
{
    protected $fillable = [
        'expense_type', 'amount_try', 'currency',
        'amount_original', 'description', 'expense_date', 'created_by',
    ];

    protected $casts = ['expense_date' => 'date'];

    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
