<?php

namespace App\Services\FetchTweet;

use App\Http\Traits\FetchTweetTrait;
use App\Models\Streak;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class FetchTweetService
{

    use FetchTweetTrait;


    public function fetchTweets()
    {

        if ($users = $this->usersNeedsTweets()) {

            foreach ($users as $user) {

                return $this->searchResults(streak: $user->streaks[0], username: $user->username);

                // somethings to consider...I need to know the tweet I stopped at last. so I don't have to fetch all tweets all over again

                // I can have tweet fetch logger-- I will use this to go back to the track from the last time I fetched

            }
        } else {

            dd('no streaks to be searched for');
        }
    }

    public function prepareUsers(Collection  $users)
    {
        foreach ($users as $key => $user) {

            dd($user);

            // return $this->searchResults(username: $user->use);
        }
    }


    private function getUserDetails(): Collection
    {
        $date =  Carbon::now()->format('Y-m-d');

        return User::withWhereHas('streaks', function ($query) use ($date) {
            $query->where('status', Streak::ACTIVE)
                ->whereDate('created_at', '<=', $date)
                ->whereDate('end_date', '>', $date);
        })->get();
    }

    private function usersNeedsTweets()
    {
        if ($this->getUserDetails()->isNotempty()) {

            return $this->getUserDetails();
        }

        return false;
    }
}
