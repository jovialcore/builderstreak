<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use App\Services\DashbordService;
use App\Services\StreakService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected DashbordService $dashbordService)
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
        

        dd(Auth::id());
        
        return view('Dashboard.home', [

            'details' => $this->dashbordService->getStreakDetails(),
        ]);
    }

    public function getPercentage()
    {
        $this->dashbordService->getStreakDetails();
    }
}
