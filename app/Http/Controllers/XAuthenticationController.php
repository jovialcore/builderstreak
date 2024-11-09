<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Contracts\User as ContractsUser;
use Laravel\Socialite\Facades\Socialite;

class XAuthenticationController extends Controller
{

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('x')->redirect();
    }


    public function callback()
    {

        Socialite::driver('x')->user();

        return view('Profile.account');
    }



    public function xAuthorize()
    {


        return view('auth.x-authorize');
    }
}
