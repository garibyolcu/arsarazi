<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Property extends Model
{
    protected $fillable = [
        'ada', 'parsel', 'area_m2', 'parcel_query_url',
        'province_id', 'district_id', 'neighborhood_id',
        'property_type', 'zoning_status', 'zoning_details',
        'description', 'source_type', 'portfolio_status',
        'is_published', 'created_by',
    ];

    protected $casts = [
        'zoning_details' => 'array',
        'is_published' => 'boolean',
        'area_m2' => 'decimal:2',
    ];

    public function province(): BelongsTo { return $this->belongsTo(Province::class); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function neighborhood(): BelongsTo { return $this->belongsTo(Neighborhood::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function prices(): HasMany { return $this->hasMany(PropertyPrice::class)->orderByDesc('effective_date'); }
    public function latestPrice(): HasOne { return $this->hasOne(PropertyPrice::class)->latestOfMany('effective_date'); }
    public function media(): HasMany { return $this->hasMany(PropertyMedia::class)->orderBy('sort_order'); }
    public function sources(): HasMany { return $this->hasMany(PropertySource::class); }
    public function ownerships(): HasMany { return $this->hasMany(PropertyOwnership::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }
    public function listing(): HasOne { return $this->hasOne(Listing::class); }

    public function owners(): BelongsToMany
    {
        return $this->belongsToMany(Investor::class, 'property_ownerships')
            ->withPivot('share_percentage', 'ownership_type', 'acquired_date', 'released_date')
            ->withTimestamps();
    }

    public function getLocationAttribute(): string
    {
        return collect([
            $this->neighborhood?->name,
            $this->district?->name,
            $this->province?->name,
        ])->filter()->implode(', ');
    }
}
