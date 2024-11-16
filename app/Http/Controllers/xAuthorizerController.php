<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

class xAuthorizerController extends Controller
{

    public function xAuthorize()
    {
        return view('auth.x-authorize');
    }


    public function redirect(): RedirectResponse
    {
        return Socialite::driver('x')
            ->scopes(['tweet.read users.read offline.access'])

            ->redirect();
    }
}
