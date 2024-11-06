<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class ProfileService {


    public function __construct()
    {
        
    }


    public function getProfileDetails(){

         return dd(auth()->user());
    }
}
