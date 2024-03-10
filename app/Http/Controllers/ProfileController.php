<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{

    public function index()
    {
        return view('Profile.account');
    }


    public function billing()
    {
        return view('Profile.billing');
    }




}
