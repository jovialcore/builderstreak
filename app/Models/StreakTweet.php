<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StreakTweet extends Model
{
    use HasFactory;

    protected $fillable = ['tweet_id'];
    protected $casts  = [
        'tweet_media' => 'array',
        'threads' => 'array',
        'entities' => 'array',
        'quoted_status' => 'array',
        'tweet_created_at' => 'date'
    ];
}
