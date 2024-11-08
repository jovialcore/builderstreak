<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileFormRequest;
use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{


    public function __construct(protected ProfileService $profileService) {}
    public function index()
    {

        $userDetails =  $this->profileService->getProfileDetails();

        return view('Profile.account', compact('userDetails'));
    }


    public function update(ProfileFormRequest $request)
    {
        try {

            $this->profileService->updateDetails($request);

            return redirect()->route('account.index')->with('success', 'Profile details updated successfully 🎊');
        } catch (\Throwable $th) {
            redirect()->back()->withErrors(['error' => 'There was an error updating profile. Please try again']);
        }
    }




    public function billing()
    {
        return view('Profile.billing');
    }
}
