<?php

namespace App\Services;

use App\Models\Streak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashbordService
{


    public function  __construct() {}


    public function getStreakDetails(): array|bool
    {


        $streakQuery = new Streak();

        $streak = $streakQuery->with('streakTweets')->withCount('streakTweets')->where('user_id', Auth::id())->where('status', Streak::ACTIVE)->first();

        if (!$streak) {
            return false;
        }

        $startDate = Carbon::parse($streak->start_date);

        $topStreaks = $streakQuery->where('user_id', Auth::id())->get() ?? []; // this is bad. fix

        $activeStreakUrl = $streak->url_slug ?? [];

        $streakTiny = $streak;

        $totalDays = $this->getTotalDays($streak);

        $remainingDaysLeft = (int)   $totalDays - (int) floor($this->getRmainingDaysLeft($startDate));

        $totalDaysCompleted =  (int) floor($this->getRmainingDaysLeft($startDate));
        
        $percentage = ($totalDaysCompleted  / $totalDays) * 100;

        $percentageLeft = (int) floor($percentage);




        return compact('percentageLeft', 'remainingDaysLeft', 'totalDays', 'streakTiny', 'topStreaks');
    }


    private function getTotalDays(Streak $streak): string
    {



        $startDate = Carbon::parse($streak->start_date);
        $endDate = Carbon::parse($streak->end_date);

        $totalDays = (int) floor($startDate->diffInDays($endDate));


        return $totalDays;
    }

    private function getRmainingDaysLeft(Carbon $startDate): string
    {
        $todayDate = Carbon::now();
        $remainingDays = $startDate->diffInDays($todayDate);


        return $remainingDays;
    }
}
