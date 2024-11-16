<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use App\Models\User;
use App\Services\Auth\XAuthorizerService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

class xAuthorizerController extends Controller
{


    public function __construct(protected XAuthorizerService $xAuthorizerService) {}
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


    public function callback()
    {
        try {
            $this->xAuthorizerService->updateDetails();
        } catch (\Exception $e) {

            return redirect()->route('xAuthorize')->wit('error', $e->getMessage());
        }
    }
}
