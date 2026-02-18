<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomResetPassword;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uid',
        'company_name',
        'surname',
        'othernames',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'email_verified',
        'last_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the registration token used by this user.
     */
    public function registrationToken(): HasOne
    {
        return $this->hasOne(RegistrationToken::class);
    }



    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }


    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }


    /**
     * Get the profile for the user
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }


    /**
     * Get the full name of the user.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->surname} {$this->othernames}";
    }

    /**
     * Get wallet balance
     */
    public function getBalanceAttribute(): float
    {
        return $this->wallet?->balance ?? 0.00;
    }

    /**
     * Boot method to create wallet automatically
     */
    protected static function booted()
    {
        static::created(function ($user) {
            $user->wallet()->create([
                'balance' => 0.00,
            ]);
        });
    }


    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }






    public function profileImageUrl()
    {
        if ($this->profile && $this->profile->avatar) {
            return asset('storage/avatars/' . $this->profile->avatar);
        }
        return asset('assets/img/avatar/avatar.png');
    }

    /**
     * Boot method to create profile automatically
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            $user->profile()->create([]);
        });
    }



    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }


    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }


    /**
     * Check if email is verified.
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified === 'Yes';
    }



    /**
     * Update last login timestamp.
     */
    public function updateLastLogin(): void
    {
        $this->update(['last_login' => now()]);
    }
}
