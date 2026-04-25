<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceFee extends Model
{
    protected $fillable = [
        'transaction_id', 'investor_id', 'amount_try',
        'currency', 'amount_original', 'received_by', 'paid_at', 'notes',
    ];

    protected $casts = ['paid_at' => 'date'];

    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
    public function investor(): BelongsTo { return $this->belongsTo(Investor::class); }
    public function receivedBy(): BelongsTo { return $this->belongsTo(User::class, 'received_by'); }
}
