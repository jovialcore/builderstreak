<?php

namespace App\Http\Traits;

use App\Models\Streak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

trait StreakTrait
{



    public function viewStreakForAuth($urlSlug)
    {


        return $this->getStreak($urlSlug, Auth::id());
    }


    public function viewStreakForGuest($urlSlug)
    {


        return $this->getStreak($urlSlug);
    }



    public function getStreak($urlSlug, $authId = null)
    {

        $streakQuery = new Streak();

        if ($authId) {

            $streakQuery = $streakQuery->where('user_id', $authId);
        } else {

            $streakQuery = $streakQuery->where('sharable', Streak::IS_SHARABLE)->whereNotNull('sharable_activity_timestamp');
        }

        $streak = $streakQuery->where('url_slug', $urlSlug)
            ->with('streakTweets')
            ->withCount('streakTweets')->first();

        $streakTweets = $streak->streakTweets()->paginate(15);

        $overview = array_reduce($streak->streakTweets->toArray(), function ($carry, $item) use ($streak) {

          
            $carry['id'] = $item['id'];
            $carry['days'] = (int) floor(Carbon::createFromFormat('Y-m-d', $streak['start_date'])->diffInDays(Carbon::createFromFormat('Y-m-d', $streak['end_date'])));
            $carry['reply_count'] = ($carry['reply_count'] ?? 0) + $item['reply_count'];
            $carry['retweet_count'] = ($carry['retweet_count'] ?? 0) + $item['retweet_count'];
            $carry['quote_count'] = ($carry['quote_count'] ?? 0) + $item['quote_count'];
            $carry['views_count'] = ($carry['views_count'] ?? 0) + (is_numeric($item['views_count']) ? $item['views_count'] : 0);

            return $carry;
        }, []);


        return compact('overview', 'streak', 'streakTweets');
    }

    private function establishQueryForStreakStory(): \illuminate\Database\Eloquent\Builder
    {

        $streakQuery = new Streak();

        if (Auth::id()) {

            return $streakQuery->where('user_id', Auth::id());
        } else {

            return $streakQuery->where('sharable', Streak::IS_SHARABLE)->whereNotNull('sharable_activity_timestamp');
        }
    }


}
