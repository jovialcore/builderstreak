<?php

namespace App\Services\Share;

use App\Http\Traits\StreakTrait;
use App\Models\Streak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ShareService
{

    use StreakTrait;


    public function toggleSharable($request)
    {
        $streak = Streak::where('url_slug', $request->urlSlug)->first();

        if ($streak->sharable == Streak::IS_NOT_SHARABLE) {

            $streak->sharable = Streak::IS_SHARABLE;

            $streak->sharable_activity_timestamp = Carbon::now();

            return $streak->save();
        }

        if ($streak->sharable == Streak::IS_SHARABLE) {

            $streak->sharable = Streak::IS_NOT_SHARABLE;

            $streak->sharable_activity_timestamp = Carbon::now();

            return $streak->save();
        }
    }



    public function viewStreak($request)
    {
        $isAuthenticated = Auth::check();

        if ($isAuthenticated) {

            $this->redirectToViewForAuth($request);
        } else {

            $this->redirectToViewForGuest($request);
        }
    }


    public function redirectToViewForAuth($request)
    {

        return $this->viewStreakForAuth($request->urlSlug);
    }


    public function redirectToViewForGuest($request)
    {

        return $this->viewStreakForGuest($request->urlSlug);
    }
}
