<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\User;
use Exception;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;

class XAuthorizerService
{

    public function __construct() {}


    public function updateDetails(): void
    {

        try {
            $userResponse = Socialite::driver('x')->user();


            if (!$userResponse) {

                throw new UserException('Sorry. We were not able to authorize your account. Please try again');
            }
            $user = Auth::user();

            $user->x_id = $userResponse->user['id'];
            $user->x_username = $userResponse->user['username'];
            $user->x_pfp = $userResponse->user['profile_image_url'];
            $user->x_authorized = User::IS_X_AUTHORIZE;
            $user->save();
        } catch (\Throwable $th) {

            throw $th;
        }
    }
}
