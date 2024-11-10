<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Contracts\User as ContractsUser;
use Laravel\Socialite\Facades\Socialite;

class XAuthenticationController extends Controller
{

    // public function redirect(): RedirectResponse
    // {
    //     return Socialite::driver('x')
    //         ->scopes(['tweet.read users.read offline.access'])

    //         ->redirect();
    // }

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')


            ->redirect();
    }

    public function callback()
    {
        $userResponse = Socialite::driver('google')->user();


        $user = User::where('email', $userResponse->getEmail())->first();

        if (!$user) {

            $user = new User();
            $user->email = $userResponse->getEmail();
        }

        if (!isset($user->bds_username)) {
            $baseUsername = explode(" ", $userResponse->getName())[0];
            $bdsUsernameToAssign = $baseUsername;

            if (User::where('bds_username', $bdsUsernameToAssign)->exists()) {
                do {
                    $randomNumber = mt_rand(10, 9999);
                    $bdsUsernameToAssign = $baseUsername . $randomNumber;
                } while (User::where('bds_username', $bdsUsernameToAssign)->exists());
            }

            $user->bds_username = $bdsUsernameToAssign;
        }

        // Update user details
        $user->name = $userResponse->getName();
        $user->google_id = $userResponse->getId();
        $user->pfp = $userResponse->getAvatar();
        $user->email_verified_at = Carbon::now();
        $user->save();


        Auth::login($user);

        return redirect()->intended('account');
    }



    public function xAuthorize()
    {
        return view('auth.x-authorize');
    }
}
