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

        $streak = $streakQuery->with('streakTweets')->withCount('streakTweets')
            ->where('user_id', Auth::id())
            ->where('status', Streak::ACTIVE)
            ->first();

        if (!$streak) {
            return false;
        }

        $startDate = Carbon::parse($streak->start_date);
        $endDate = Carbon::parse($streak->end_date);
        $todayDate = Carbon::now();

        $topStreaks = $streakQuery->where('user_id', Auth::id())->get() ?? []; 

        $activeStreakUrl = $streak->url_slug ?? [];

        $streakTiny = $streak;

        $totalDays = $this->getTotalDays($streak);
        $remainingDaysLeft = $this->getRemainingDaysLeft($endDate);
        
        $totalDaysCompleted = max(0, $totalDays - $remainingDaysLeft);
        $totalDaysCompleted = min($totalDaysCompleted, $totalDays);
        
        $percentage = $totalDays > 0 ? min(100, ($totalDaysCompleted / $totalDays) * 100) : 0;
        $percentageLeft = (int) floor($percentage);

        return compact('percentageLeft', 'remainingDaysLeft', 'totalDays', 'streakTiny', 'topStreaks');
    }


    private function getTotalDays(Streak $streak): int
    {
        $startDate = Carbon::parse($streak->start_date);
        $endDate = Carbon::parse($streak->end_date);

        $totalDays = (int) $startDate->diffInDays($endDate) + 1;

        return $totalDays;
    }

    private function getRemainingDaysLeft(Carbon $endDate): int
    {
        $todayDate = Carbon::now();
        
        if ($endDate->greaterThan($todayDate)) {
            return (int) $todayDate->diffInDays($endDate);
        }
        
        return 0;
    }
}
