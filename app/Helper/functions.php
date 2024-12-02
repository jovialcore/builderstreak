<?php

namespace App\Helper;

use App\Models\Streak;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

if (!function_exists('generate_job_url_slug')) {

    function generate_job_url_slug(string $jobTitle): string
    {
        $randomAlphaNumeric = Str::random(16);
        $slugPrepared = "$jobTitle-$randomAlphaNumeric";
        $slug = Str::slug($slugPrepared);
        return $slug;
    }
}


if (!function_exists('prepare_tweet_media')) {

    function prepare_tweet_media(array $tweets): null|array
    {
        if (isset($tweets['media']) && count($tweets['media']) > 0) {

            return $tweets['media'];
        }
        return null;
    }
}




if (!function_exists('story_annoucement')) {

    function story_annoucement(Streak $streak): string
    {

        if (Auth::check()) {
            return 'Your  Streak Journey  and Summary';
        }

        return $streak->user->name . "'s streak journey and summary for '$streak->name'";
    }
}



if (!function_exists('streak_url_slug')) {

    function streak_url_slug()
    {
        if (Auth::check()) {
            return Streak::where('user_id', Auth::id())
                ->where('status', Streak::ACTIVE)
                ->first()->url_slug ?? null;
        }

        return null;
    }
}
