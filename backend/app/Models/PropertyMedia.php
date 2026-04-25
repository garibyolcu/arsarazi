<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyMedia extends Model
{
    protected $fillable = ['property_id', 'type', 'path', 'thumbnail_path', 'caption', 'sort_order'];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . ltrim($this->path, '/'));
    }
}
