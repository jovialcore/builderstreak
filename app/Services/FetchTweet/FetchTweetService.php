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
            }
        } else {

            return false;
        }
    }

    private function getUserDetails(): Collection
    {
        $date =  Carbon::now()->format('Y-m-d');

        return User::withWhereHas('streaks', function ($query) use ($date) {
            $query->where('status', Streak::ACTIVE)
                ->whereDate('start_date', '<=', $date)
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
