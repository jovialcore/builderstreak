<?php

namespace App\Services\Traits;

use App\Models\Streak;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

trait StreakGeneratorTrait
{

    private function streakGenerator($urlSlug) {}

    private function arrayIsValidAndHasData(array $array): bool
    {

        if (isset($array) && count($array) > 0) {
            return true;
        }

        return false;
    }


    public function prepareStreakkTweetSubs(object|array|string $data): null|array
    {

        if (gettype($data) ==   'string') {
            return  json_decode($data, true);
        }

        return $data;
    }


    private function prepareQuotes(LengthAwarePaginator $streakTweets): Collection
    {

        
        return $streakTweets->transform(function ($tweet) {

            if ((gettype($tweet->quoted_status) ==   'string')  && !is_null($tweet->quoted_status)) {

                $quotes = json_decode($tweet->quoted_status, true);


                if ($quotes['user']['screen_name'] == $tweet['twitter_username']) {


                    $tweet['quoted_user_status'] = 'from_user';

                } else {

                    $tweet['quoted_user_status'] = 'from_user'; // fallback 
                }
            }

            return $tweet;
        });
    }
}
