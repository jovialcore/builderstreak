<?php

namespace App\Http\Controllers;

use App\Http\Requests\StreakFormRequest;
use App\Models\Streak;
use App\Services\StreakService;
use App\Http\Traits\FetchTweetTrait;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StreakController extends Controller
{


    use FetchTweetTrait;

    public function __construct(protected StreakService $streakService) {}


    public function viewStreak($urlSlug)
    {

        ['overview' => $overview, 'streak' => $streak, 'streakTweets' => $streakTweets] = $this->streakService->viewStreak($urlSlug);


        return view('Streak.View.auth-view', compact('overview', 'streak', 'streakTweets'));
    }



    public function viewStreakForGuest(Request $request)
    {

        ['overview' => $overview, 'streak' => $streak, 'streakTweets' => $streakTweets] = $this->streakService->viewStreak($urlSlug);


        return view('Streak.View.auth-guest', compact('overview', 'streak', 'streakTweets'));
    }


    public function createStreak()
    {

        return view('Streak.create');
    }


    public function store(StreakFormRequest $request)
    {

        try {
            $streakService = $this->streakService->saveStreak($request);

            if ($streakService) {
                return redirect()->route('home');
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function generateStory($urlSlug, Request $request)
    {
        $streakStory = $this->streakService->generateStory($urlSlug, $request);

        return view('Streak.generate', $streakStory);
    }


    public function generateStoryTimeline($urlSlug, $endDate, $startDate)
    {

        $streakStory = $this->streakService->generateStoryTimeline($urlSlug,  $endDate, $startDate);

        return view('Streak.generate', $streakStory);
    }

    public function fetcher()
    {

        return $this->searchResults();
    }




    public function privateStreakView(): View
    {

        return view('Streak.Error.not-public');
    }
}
