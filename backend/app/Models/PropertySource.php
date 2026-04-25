<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertySource extends Model
{
    protected $fillable = [
        'property_id', 'source_name', 'source_contact',
        'source_phone', 'source_email', 'notes', 'introduced_at',
    ];

    protected $casts = ['introduced_at' => 'date'];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
}
