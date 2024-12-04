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

    

        $details = $this->dashbordService->getStreakDetails();

        if ($details)
            return view('Dashboard.home', [

                'details' => $this->dashbordService->getStreakDetails(),
            ]);

            

        return  view('Dashboard.home')->with('msg', 'Dashboard Stats are not availble until you create a streak. Create a streak to begin');
    }

    public function getPercentage()
    {
        $this->dashbordService->getStreakDetails();
    }
}
