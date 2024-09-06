<?php

namespace App\Services;

use App\Models\Streak;
use App\Models\StreakTweet;
use App\Services\Traits\StreakGeneratorTrait;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Ramsey\Uuid\Uuid;

class StreakService
{

    use StreakGeneratorTrait;

    public function viewStreak($urlSlug)
    {

        $streak = Streak::where('user_id', Auth::id())
            ->where('url_slug', $urlSlug)
            ->withCount('streakTweets')->first();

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


    public function generateStory($urlSlug, $request): array
    {
        $streak = Streak::where('url_slug', $urlSlug)->where('user_id', Auth::id())->first();

        $streakTweets = $streak->streakTweets(function ($queryBuilder) {
            return $queryBuilder->orderBy('created_at', 'asc');
        })->paginate(8);


        $createdAt = Carbon::parse($streak->created_at)->format('Y-m-d');


        $timeline = $this->getTimeline($createdAt, $streak->end_date);


        return compact('streak', 'streakTweets', 'timeline');
    }


    private function getTimeline($startDate, $endDate): array
    {
        $startDate = Carbon::parse($startDate);

        $endDate = Carbon::parse($endDate);

        $periods = CarbonPeriod::create($startDate, '1 week', $endDate);



        $weekHolder = [];

        foreach ($periods as $index => $date) {
            $weekEndDate  = $date->copy()->addWeek()->subDay();

            if ($weekEndDate > $endDate) {

                $weekEndDate = $endDate;
            }
            $weekHolder['week ' . $index + 1] = explode('-', $date->format('d M, Y') . '-' . $weekEndDate->format('d M, Y'));

            if ($weekEndDate->eq($endDate)) {
                break;
            }
        }

        return $weekHolder;
    }


    public function generateStoryTimeline($urlSlug, $startDate, $endDate): array
    {

        $streak = Streak::where('url_slug', $urlSlug)->where('user_id', Auth::id())->first();

        $startDate =  Carbon::parse($startDate)->format('Y-m-d');

        $endDate = Carbon::parse($endDate)->format(('Y-m-d'));



        $timeline = $this->getTimeline($startDate , $streak->end_date);


        $streakTweets = $streak->streakTweets()
            ->select('*')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->addSelect(DB::raw("ABS(DATEDIFF(created_at, '$startDate')) AS date_difference"))
            ->orderBy('date_difference')
            ->orderBy('created_at')
            ->paginate(4);

        return  compact('streakTweets', 'streak', 'timeline');
    }



    private function timelineTweetRequested($request)
    {
        if ($request->has('start_date')  && $request->has('end_date')) {
            return true;
        }

        return false;
    }
}
