<?php

namespace App\Http\Controllers;

use App\Http\Requests\StreakFormRequest;
use App\Services\StreakService;
use Illuminate\Http\Request;

class StreakController extends Controller
{


    public function __construct(protected StreakService $streakService)
    {
    }
    public function viewStreak()
    {
        return view('Streak.view');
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
                
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function generateStory()
    {

        return view('Streak.generate');
    }
}
