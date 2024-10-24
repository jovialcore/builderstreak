<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $activeStreakUrl = Streak::where('status', Streak::ACTIVE)->first()->url_slug ?? [];
        $topStreaks = Streak::limit(10)->get() ?? [];

        return view('Dashboard.home', [

            'activeStreakUrl' => $activeStreakUrl,
            'topStreaks' => $topStreaks 

        ]);
    }
}
