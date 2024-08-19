<?php

namespace App\Services;

use App\Models\Streak;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Ramsey\Uuid\Uuid;

class StreakService
{
    public function viewStreak($urlSlug)
    {

        $streak = Streak::where('user_id', Auth::id())->where('url_slug', $urlSlug)->with('streakTweets')->withCount('streakTweets')->first();


        $data =  $streak->streakTweets->toArray();


        $overview = array_reduce($data, function ($carry, $item) use ($streak) {

            return [
                'id' => $item['id'],

                'days' => (int) floor(Carbon::createFromFormat('Y-m-d H:i:s', $streak['created_at'])->diffInDays(Carbon::createFromFormat('Y-m-d', $streak['end_date']))),


                'comments' => !isset($carry['comments'])  ? $item['no_of_replies']  :  $item['no_of_replies'] + $carry['comments'],

                'retweets' =>  !isset($carry['retweets'])  ? $item['no_of_retweets']  :  $item['no_of_retweets'] + $carry['retweets'],

                'quotes' =>  !isset($carry['quotes'])  ? $item['no_of_quotes']  :  $item['no_of_quotes'] + $carry['quotes'],

                'impressions' => Number::abbreviate(
                    !isset($carry['impressions'])
                        ? (is_numeric($item['no_of_impressions']) ? $item['no_of_impressions'] : 0)
                        : ((is_numeric($item['no_of_impressions']) ? $item['no_of_impressions'] : 0) +
                            (is_numeric($carry['impressions']) ? $carry['impressions'] : 0))
                ),
            ];
        }, []);


        return compact('overview', 'streak');
    }

    public function saveStreak($request)
    {

        $data = $request->all();

        $data['user_id'] = Auth::id();

        $streak = new Streak;

        $streak->user_id = Auth::id();
        $streak->name = $request->name;
        $streak->social_media_platform = $request->social_media_platform;
        $streak->end_date = $request->end_date;
        $streak->description = $request->description;
        $streak->url_slug = (string) Uuid::uuid4();

        return $streak->save();
    }
}
