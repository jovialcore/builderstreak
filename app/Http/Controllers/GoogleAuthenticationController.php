<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Notifications\WelcomeNewUserNotification;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Auth;

use Laravel\Socialite\Facades\Socialite;

class GoogleAuthenticationController extends Controller
{



    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')


            ->redirect();
    }

    public function callback()
    {
        $userResponse = Socialite::driver('google')->stateless()->user();

        $user = User::where('email', $userResponse->getEmail())->first();

        $aNewUser  = false;

        if (!$user) {

            $aNewUser = true;

            $user = new User();
            $user->email = $userResponse->getEmail();



            $baseUsername = explode(" ", $userResponse->getName())[0];
            $bdsUsernameToAssign = $baseUsername;


            $bdUsernameIsAssignable = User::where('bds_username', $bdsUsernameToAssign)->exists();

            if ($bdUsernameIsAssignable) {
                do {
                    $randomNumber = mt_rand(10, 9999);
                    $bdsUsernameToAssign = $baseUsername . $randomNumber;
                } while (!$bdUsernameIsAssignable); // until it is false, do

            }
            $user->bds_username = $bdsUsernameToAssign;
        }

        $user->name = $userResponse->getName();
        $user->google_id = $userResponse->getId();
        $user->pfp = $userResponse->getAvatar();
        $user->email_verified_at = Carbon::now();
        $user->save();


        Auth::login($user);

        if ($aNewUser) {

            $user->notify(new WelcomeNewUserNotification());


            return redirect()->intended('/streak/create');
        }


        return redirect()->intended('dashboard');
    }



    public function continueWithGoogle()
    {

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.x-authorize');
    }
}
