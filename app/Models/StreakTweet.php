<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StreakTweet extends Model
{
    use HasFactory;

    protected $casts  = [
        'tweet_media' => 'array',
        'quoted_status' => 'array',
        'threads' => 'array'
    ];
}
