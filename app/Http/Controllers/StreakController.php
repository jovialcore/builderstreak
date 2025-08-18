<?php

namespace App\Http\Controllers;

use App\Http\Requests\StreakFormRequest;
use App\Models\Streak;
use App\Services\StreakService;
use App\Http\Traits\FetchTweetTrait;
use App\Models\User;
use App\Services\FetchTweet\FetchTweetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StreakController extends Controller
{

    public function __construct(
        protected StreakService $streakService,
        protected FetchTweetService $fetchTweetService,
    ) {}


    public function viewStreak($urlSlug)
    {

       
        ['overview' => $overview, 'streak' => $streak, 'streakTweets' => $streakTweets] = $this->streakService->viewStreak($urlSlug);


        return view('Streak.View.auth-view', compact('overview', 'streak', 'streakTweets'));
    }


    public function createStreak()
    {

        return view('Streak.Creation.create');
    }


    public function store(StreakFormRequest $request)
    {

        try {
            $streakService = $this->streakService->saveStreak($request);

            if ($streakService) {

                return redirect()->route('dashboard');
            }
        } catch (\Throwable $th) {

            report($th);
            throw $th;
        }
    }

    

    public function streakStory($urlSlug, Request $request)
    {
        $streakStory = $this->streakService->streakStory($urlSlug, $request);


        if (Auth::check()) {
            return view('Streak.Generate.generate', $streakStory);
        } else {
            return view('Streak.Generate.guest-generate', $streakStory);
        }
    }


    public function generateStoryTimeline($urlSlug, $endDate, $startDate)
    {

        $streakStory = $this->streakService->generateStoryTimeline($urlSlug,  $endDate, $startDate);

        if (Auth::check()) {
            return view('Streak.Generate.generate', $streakStory);
        } else {
            return view('Streak.Generate.guest-generate', $streakStory);
        }


    }

    public function fetcher()
    {

        return $this->fetchTweetService->fetchTweets();
    }




    public function privateStreakView(): View
    {

        return view('Streak.Error.not-public');
    }


    public function XAuthorizerPage()
    {



        return view('Streak.Creation.xAuthorize');
    }
}
