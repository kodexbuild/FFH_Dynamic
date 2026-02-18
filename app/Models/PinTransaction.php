<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class PinTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'batch_ref',
        'network',
        'denomination',
        'quantity',
        'unit_price',
        'total_amount',
        'pins',
        'paper_size',
        'cards_per_page',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'pins' => 'array',
        'quantity' => 'integer',
        'cards_per_page' => 'integer',
    ];

    /**
     * Get the user that owns the pin transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the central transaction record
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id');
    }

    /**
     * Get the transaction record (polymorphic)
     */
    public function transactionRecord(): MorphOne
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    /**
     * Get network badge color
     */
    public function getNetworkBadgeColorAttribute(): string
    {
        return match ($this->network) {
            'MTN' => 'bg-warning text-white',
            'AIRTEL' => 'bg-danger',
            'GLO' => 'bg-success',
            '9MOBILE' => 'bg-info',
            default => 'bg-secondary',
        };
    }
}
