<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'document_type', 'title', 'property_id', 'investor_id',
        'transaction_id', 'file_path', 'is_template', 'metadata', 'notes', 'created_by',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_template' => 'boolean',
    ];

    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
    public function investor(): BelongsTo { return $this->belongsTo(Investor::class); }
    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
