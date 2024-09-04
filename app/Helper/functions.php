<?php

namespace App\Helper;

use Illuminate\Database\Eloquent\Collection;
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



    function prepare_tweet_media(Collection $tweets)
    {

        foreach ($tweets as $tweet) {
            return $tweet->tweet_meida;
        }
    }
}
