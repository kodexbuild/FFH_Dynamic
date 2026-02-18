<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class WalletTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'type',
        'payment_method',
        'payment_reference',
        'payment_channel',
        'payment_metadata',
    ];

    protected $casts = [
        'payment_metadata' => 'array',
    ];

    /**
     * Get the user that owns the wallet transaction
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
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the transaction record (polymorphic)
     */
    public function transactionRecord(): MorphOne
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    /**
     * Check if this is a funding transaction
     */
    public function isFunding(): bool
    {
        return $this->type === 'funding';
    }

    /**
     * Check if this is a withdrawal transaction
     */
    public function isWithdrawal(): bool
    {
        return $this->type === 'withdrawal';
    }
}
