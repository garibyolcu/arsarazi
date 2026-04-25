<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyPrice extends Model
{
    protected $fillable = [
        'property_id', 'price_try', 'price_usd', 'price_eur', 'price_gold_gram',
        'price_per_m2_try', 'rates_snapshot', 'notes', 'effective_date', 'created_by',
    ];

    protected $casts = [
        'rates_snapshot' => 'array',
        'effective_date' => 'date',
    ];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
