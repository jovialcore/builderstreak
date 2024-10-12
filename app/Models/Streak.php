<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Streak extends Model
{

    const ACTIVE = 1;
    
    const IS_SHARABLE = 1;

    const IS_NOT_SHARABLE = 0;

    use HasFactory;

    protected $fillable = ['social_media_platform', 'description', 'name', 'end_date'];




    public function streakTweets()
    {
        return $this->hasMany(StreakTweet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
