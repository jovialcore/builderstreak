<?php

namespace App\Http\Controllers;


use App\Services\XAuthorizerService;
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

            return redirect()->route('streak.create');
        } catch (\Exception $e) {

            throw $e;
        }
    }
}
