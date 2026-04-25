<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'property_id', 'transaction_type',
        'buyer_investor_id', 'seller_investor_id',
        'buyer_name_manual', 'seller_name_manual',
        'transaction_date', 'actual_price_try', 'deed_price_try',
        'actual_price_usd', 'actual_price_eur', 'actual_price_gold',
        'rates_snapshot', 'notes', 'handled_by',
    ];

    protected $casts = [
        'rates_snapshot' => 'array',
        'transaction_date' => 'date',
    ];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function buyer(): BelongsTo { return $this->belongsTo(Investor::class, 'buyer_investor_id'); }
    public function seller(): BelongsTo { return $this->belongsTo(Investor::class, 'seller_investor_id'); }
    public function handledBy(): BelongsTo { return $this->belongsTo(User::class, 'handled_by'); }
    public function expenses(): HasMany { return $this->hasMany(TransactionExpense::class); }
    public function serviceFees(): HasMany { return $this->hasMany(ServiceFee::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }

    public function getTotalExpensesAttribute(): float
    {
        return $this->expenses->sum('amount_try');
    }
}
