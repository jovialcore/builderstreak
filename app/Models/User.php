<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens as SanctumHasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SanctumHasApiTokens;


    const IS_X_AUTHORIZE = 1;

    const NOT_X_AUTHORIZE = 0;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'x_username',
        'password',
        'bds_username',
        'pfp',
        'bio',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function streaks(): HasMany
    {
        return $this->hasMany(Streak::class);
    }


    public static function isXAuthorized()
    {
        return self::where('id', auth()->id())
            ->where('x-authorized', Streak::IS_X_AUTHORIZE)
            ->exists();
    }
}
