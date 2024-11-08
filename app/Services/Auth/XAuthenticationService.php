<?php

namespace App\Services\Auth;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class XAuthenticationService
{


    public function __construct() {}
    
    public function getProfileDetails()
    {

        return auth()->user();
    }

    public function updateDetails($request): void
    {

        // $file = $request->validated()['pfp'];

        // $storage =  Storage::disk('local')->put(auth()->user()->bds_username, $file);

        $user = auth()->user();

        $user->update($request->validated());
    }
}
