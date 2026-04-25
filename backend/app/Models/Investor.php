<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Investor extends Model
{
    protected $fillable = [
        'national_id', 'first_name', 'last_name',
        'phone', 'email', 'address', 'notes', 'created_by',
    ];

    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function ownerships(): HasMany { return $this->hasMany(PropertyOwnership::class); }
    public function buyerTransactions(): HasMany { return $this->hasMany(Transaction::class, 'buyer_investor_id'); }
    public function sellerTransactions(): HasMany { return $this->hasMany(Transaction::class, 'seller_investor_id'); }
    public function serviceFees(): HasMany { return $this->hasMany(ServiceFee::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'property_ownerships')
            ->withPivot('share_percentage', 'ownership_type', 'acquired_date', 'released_date')
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string { return "{$this->first_name} {$this->last_name}"; }
}
