<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyRate extends Model
{
    protected $fillable = [
        'rate_date', 'usd_try', 'eur_try', 'gold_gram_try', 'all_rates', 'fetched_at',
    ];

    protected $casts = [
        'rate_date' => 'date',
        'fetched_at' => 'datetime',
        'all_rates' => 'array',
    ];
}
