<?php

namespace App\Http\Controllers;

use App\Http\Requests\StreakFormRequest;
use App\Models\Streak;
use App\Services\StreakService;
use Illuminate\Http\Request;

class StreakController extends Controller
{


    public function __construct(protected StreakService $streakService)
    {
    }
    public function viewStreak($urlSlug)
    {

        $streak = Streak::where('url_slug', $urlSlug)->first();

        return view('Streak.view', ['streak' => $streak]);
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

    public function generateStory()
    {

        return view('Streak.generate');
    }
}
