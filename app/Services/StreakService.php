<?php

namespace App\Services;

use App\Models\Streak;
use App\Services\Traits\StreakGeneratorTrait;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Ramsey\Uuid\Uuid;

class StreakService
{

    use StreakGeneratorTrait;

    public function viewStreak($urlSlug)
    {

        $streak = Streak::where('user_id', Auth::id())
            ->where('url_slug', $urlSlug)
            ->with('streakTweets')->withCount('streakTweets')->first();

        $streakTweets = $streak->streakTweets()->paginate(15);

        $overview = array_reduce($streak->streakTweets->toArray(), function ($carry, $item) use ($streak) {

            $carry['id'] = $item['id'];
            $carry['days'] = (int) floor(Carbon::createFromFormat('Y-m-d H:i:s', $streak['created_at'])->diffInDays(Carbon::createFromFormat('Y-m-d', $streak['end_date'])));
            $carry['comments'] = ($carry['comments'] ?? 0) + $item['no_of_replies'];
            $carry['retweets'] = ($carry['retweets'] ?? 0) + $item['no_of_retweets'];
            $carry['quotes'] = ($carry['quotes'] ?? 0) + $item['no_of_quotes'];
            $carry['impressions'] = ($carry['impressions'] ?? 0) + (is_numeric($item['no_of_impressions']) ? $item['no_of_impressions'] : 0);

            return $carry;
        }, []);


        return compact('overview', 'streak', 'streakTweets');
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


    public function generateStory($urlSlug)
    {

        $streak = Streak::where('url_slug', $urlSlug)->with('streakTweets')->first();

        return $this->getTimelineDifference($streak->created_at, $streak->end_date);
    }


    private function getTimelineDifference($startDate, $endDate)
    {

        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        $monthDIff = $startDate->floatDiffInMonths($endDate);

        $timelineArray = [];
        $periods = CarbonPeriod::create($startDate, '1 week', $endDate);

        foreach ($periods as $index => $date) {
        
        $weekEndDate = $date
        }
    }
}
