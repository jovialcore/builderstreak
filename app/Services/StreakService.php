<?php

namespace App\Services;

use App\Http\Traits\StreakTrait;
use App\Models\Streak;
use App\Services\Traits\StreakGeneratorTrait;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class StreakService
{

    use StreakGeneratorTrait, StreakTrait;


    public function viewStreak($urlSlug)
    {

        if (Auth::check()) {


            return $this->viewStreakForAuth($urlSlug);
        } else {


            return $this->viewStreakForGuest($urlSlug);
        }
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




    public function streakStory($urlSlug)
    {

        if (Auth::check()) {

            return $this->generateStory($urlSlug, Auth::id());

        } else {


            return  $this->generateStory($urlSlug);
        }
    }



    private function generateStory($urlSlug, $authId = null): array
    {


        $streakQuery = new Streak();

        if ($authId) {

            $streakQuery = $streakQuery->where('user_id', $authId);
        } else {

            $streakQuery = $streakQuery->where('sharable', Streak::IS_SHARABLE)->whereNotNull('sharable_activity_timestamp');
        }


        $streak = $streakQuery->where('url_slug', $urlSlug)->with('streakTweets', function ($queryBuilder) {
            $queryBuilder->orderBy('tweet_created_at');
        })->first();

        $streakTweets = $streak->streakTweets(function ($queryBuilder) {
            return $queryBuilder->orderBy('created_at', 'asc');
        })->paginate(9);


        // passed by reference so no need for a variable or something 
        $this->prepareQuotes($streakTweets);


        $timeline =  $this->getTimeline($streak->streakTweets->pluck('tweet_created_at')->toArray());


        return compact('streak', 'streakTweets', 'timeline');
    }


    private  function getTimeline(array $dates, int $maxDays = 14)
    {
        $weekHolder = [];
        $startDate = null;

        foreach ($dates as $index => $date) {

            if ($startDate === null) {

                $startDate = $date;
            }

            $diff = $startDate->diffInDays($date);

            if ($diff >= $maxDays || $index == count($dates) - 1) {
                $weekHolder[] = [
                    'start_date' =>  $startDate->format('d M Y'),
                    'end_date' => $date->format('d M Y'),

                ];
            }

            $startDate = $date;
        };

        return $weekHolder;
    }


    public function generateStoryTimeline($urlSlug, $startDate, $endDate)
    {
        $streak = Streak::where('url_slug', $urlSlug)->with('streakTweets', function ($queryBuilder) {

            $queryBuilder->orderBy('tweet_created_at');
        })->where('user_id', Auth::id())->firstOrFail();

        // Parse and format the dates
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        // Ensure the end date is not later than the streak's end date
        $streakEndDate = Carbon::parse($streak->end_date)->endOfDay();
        $endDate = $endDate->min($streakEndDate);

        $timeline = $this->getTimeline($streak->streakTweets->pluck('tweet_created_at')->toArray());


        $streakTweets = $streak->streakTweets()
            ->select('*')
            ->whereBetween('tweet_created_at', [$startDate, $endDate])
            ->latest()
            ->paginate(4);

        return compact('streakTweets', 'streak', 'timeline');
    }

    private function timelineTweetRequested($request)
    {
        if ($request->has('start_date')  && $request->has('end_date')) {
            return true;
        }

        return false;
    }
}
