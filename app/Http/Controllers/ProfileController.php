<?php

namespace App\Http\Controllers;

use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{


    public function __construct(protected ProfileService $profileService) {}
    public function index()
    {

        $userDetails =  $this->profileService->getProfileDetails();

        return view('Profile.account', compact('userDetails'));
    }


    public function billing()
    {
        return view('Profile.billing');
    }
}
