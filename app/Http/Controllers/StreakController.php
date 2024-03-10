<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StreakController extends Controller
{
    public function viewStreak()
    {
        return view('Streak.view');
    }

    public function createStreak()
    {
        return view('Streak.create');
    }

    public function generateStory()
    {

        
        return view('Streak.generate');
    }
}
