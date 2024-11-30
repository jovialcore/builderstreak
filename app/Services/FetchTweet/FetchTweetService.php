<?php

namespace App\Services\FetchTweet;

use App\Http\Traits\FetchTweetTrait;
use App\Models\Streak;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FetchTweetService
{

    use FetchTweetTrait;


    public function fetchTweets()
    {

        if ($users = $this->usersNeedsTweets()) {

            Log::info('okay here we go. ama fetch tweets');
            foreach ($users as $user) {

                Log::info('searching the whole bunch of stuff ');
                return $this->searchResults(streak: $user->streaks[0], username: $user->x_username);
            }
        } else {

            Log::info('falsify stuff');


            return false;
        }
    }

    private function getUserDetails(): Collection|null
    {
        $date =  Carbon::now()->format('Y-m-d');

        Log::info('I was for gettinguser details');
        return User::withWhereHas('streaks', function ($query) use ($date) {
            $query->where('status', Streak::ACTIVE)
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>', $date);
        })->get();
    }

    private function usersNeedsTweets(): Collection|bool
    {

        if (null !== $this->getUserDetails() && $this->getUserDetails()->isNotempty()) {

            Log::info('i got the user detail');
            return $this->getUserDetails();
        }

        Log::info('I did not get the user detail ');
        return false;
    }
}
