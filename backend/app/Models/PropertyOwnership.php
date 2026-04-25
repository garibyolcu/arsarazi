<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyOwnership extends Model
{
    protected $fillable = [
        'property_id', 'investor_id', 'share_percentage',
        'ownership_type', 'acquired_date', 'released_date', 'notes',
    ];

    protected $casts = [
        'acquired_date' => 'date',
        'released_date' => 'date',
        'share_percentage' => 'decimal:2',
    ];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function investor(): BelongsTo { return $this->belongsTo(Investor::class); }
}
