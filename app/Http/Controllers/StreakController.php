<?php

namespace App\Http\Controllers;

use App\Http\Requests\StreakFormRequest;
use App\Models\Streak;
use App\Services\StreakService;
use Illuminate\Http\Request;

class StreakController extends Controller
{


    public function __construct(protected StreakService $streakService) {}


    public function viewStreak($urlSlug)
    {

        ['overview' => $overview, 'streak' => $streak, 'streakTweets' => $streakTweets] = $this->streakService->viewStreak($urlSlug);

        // I just enjoyed using list here. 

        return view('Streak.view', compact('overview', 'streak', 'streakTweets'));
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

    public function generateStory($urlSlug)
    {

        $streakStory = $this->streakService->generateStory($urlSlug);

        return view('Streak.generate', $streakStory);
    }

    public function timelineTweet($urlSlug, Request $request)
    {

        
        return $this->streakService->timelineTweet($urlSlug, $request);
    }
}
