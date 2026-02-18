<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'status',
        'user_id',
        'used_at',
    ];


    protected $casts = [
        'used_at' => 'datetime',
    ];

    /**
     * Get the user associated with this token.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    /**
     * Check if token is unused.
     */
    public function isUnused(): bool
    {
        return $this->status === 'unused';
    }

    /**
     * Mark token as used.
     */
    public function markAsUsed(int $userId): void
    {
        $this->update([
            'status' => 'used',
            'user_id' => $userId,
            'used_at' => now(),
        ]);
    }


    /**
     * Generate a unique 8-digit token.
     */
    public static function generateUniqueToken(): string
    {
        do {
            $token = str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (self::where('token', $token)->exists());

        return $token;
    }

}
