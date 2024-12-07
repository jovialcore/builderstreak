<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Streak extends Model
{

    const ACTIVE = 1;

    const INACTIVE = 0;

    const IS_SHARABLE = 1;

    const IS_NOT_SHARABLE = 0;

    const IS_X_AUTHORIZE = 1;

    const NOT_X_AUTHORIZE = 0;

    const FIRST_TIME = 0;

    const NOT_FIRST_TIME = 1;

    use HasFactory;

    protected $fillable = ['social_media_platform', 'description', 'name', 'end_date', 'hashtags'];

    protected $attributes  = [
        'hashtags' => '["buildInPublic", "bds"]'
    ];

    protected function hashtags(): Attribute

    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value)
        );
    }




    public function streakTweets()
    {
        return $this->hasMany(StreakTweet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function hasActiveStreak()
    {
        return self::where('user_id', Auth::id())->where('status', Streak::ACTIVE)->exists();
    }

    public static function hasNoActiveStreak()
    {
        return self::where('user_id', Auth::id())->where('status', Streak::INACTIVE)->exists();
    }
}
