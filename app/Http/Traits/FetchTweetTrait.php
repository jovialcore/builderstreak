<?php

namespace App\Http\Traits;

use App\Models\Streak;
use App\Models\StreakTweet;
use App\Models\TweetFetcherLogger;
use App\Notifications\FirstStreakNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait FetchTweetTrait
{


    // const SEARCH_TWEET_URL = 'https://api.socialdata.tools/twitter/search?query=from%3Ajovial_core+buildInPublic+-filter%3Areplies&type=Latest';

    const SEARCH_TWEET_URL = 'https://api.socialdata.tools/twitter/search?query=from%3A';

    const MAX_TWEET_PER_FETCH =  16;

    const BUILD_IN_PUBLIC = 0;

    private function request(): PendingRequest
    {

        return Http::withToken(config('services.social_data.key'))->retry('3', 300);
    }

    private function searchTweet(string $url): null|array
    {

        return $this->request()->get($url)->json();
    }

    private function getThreads(string $url): null|array
    {

        $tweetConversation = $this->request()->get($url)->json();

        $threads = $tweetConversation['tweets'];

        array_shift($threads);

        if (count($threads) > 0) {


            return $threads;
        }

        return [];
    }


    private function buildTweetSearchUrl(Streak $streak, $username,  string $type = 'Latest'): string
    {

        return self::SEARCH_TWEET_URL . $username
            . '+' . $streak->hashtags
            . '+since%3A' .  $streak->start_date // start date $this->getLastFetchDateForStreak($streak)
            . '+until%3A' . $streak->end_date // end_date range for search 
            . '+-filter%3Areplies&type=' . $type;
    }



    public function searchResults(Streak $streak, string $username): void
    {

        try {

            Log::info('this is the user name is ' . $username);

            $url = $this->buildTweetSearchUrl($streak, $username);

            $tweetData = [];

            $cursor = null;

            do {
                // cursor is our switch 💡. it is null by default so this part will definitely not run at first--even though it is the first 
                if ($cursor) {
                    $url =  $this->getUrlForCursoredTweets($url, $cursor);
                }

                $response = $this->searchTweet($url);


                $tweetData = array_merge($tweetData, $response['tweets']);

                $cursor = $this->isCursorable($response);
            } while ($cursor);

            $this->saveToDb($tweetData, $streak);

            Log::info('I was sccuessful');
        } catch (\Throwable $th) {

            Log::error($th->getMessage());
        }
    }





    public function saveToDb(array $tweetData, Streak $streak): void
    {


        foreach ($tweetData as $tweet) {

            $tweetConversationUrl = 'https://api.socialdata.tools/twitter/thread/' . $tweet['id'];


            $streakTweet = StreakTweet::firstOrNew(['tweet_id' => $tweet['id']]);



            if ($this->getThreads($tweetConversationUrl) != []) {

                $streakTweet->threads = json_encode($this->getThreads($tweetConversationUrl));
            } else {
                $streakTweet->threads = null;
            }



            $streakTweet->tweet_id = $tweet['id'];

            $streakTweet->twitter_username = 'jovial_core';
            $streakTweet->tweet_id_str = $tweet['id_str'];

            $streakTweet->tweet_created_at = Carbon::parse($tweet['tweet_created_at']);

            $streakTweet->full_text = $tweet['full_text'];

            $streakTweet->source = $tweet['source'];

            $streakTweet->truncated = $tweet['truncated'];
            $streakTweet->in_reply_to_status_id = $tweet['in_reply_to_status_id'];
            $streakTweet->in_reply_to_status_id_str = $tweet['in_reply_to_status_id_str'];
            $streakTweet->in_reply_to_user_id = $tweet['in_reply_to_user_id'];
            $streakTweet->in_reply_to_user_id_str = $tweet['in_reply_to_user_id_str'];
            $streakTweet->in_reply_to_screen_name = $tweet['in_reply_to_screen_name'];
            $streakTweet->quoted_status_id = $tweet['quoted_status_id'];
            $streakTweet->quoted_status_id_str = $tweet['quoted_status_id_str'];
            $streakTweet->is_quote_status = $tweet['is_quote_status'];
            $streakTweet->quote_count = $tweet['quote_count'];
            $streakTweet->reply_count = $tweet['reply_count'];
            $streakTweet->retweet_count = $tweet['retweet_count'];
            $streakTweet->favorite_count = $tweet['favorite_count'];
            $streakTweet->views_count = $tweet['views_count'];
            $streakTweet->bookmark_count = $tweet['bookmark_count'];
            $streakTweet->lang = $tweet['lang'];
            $streakTweet->is_pinned = $tweet['is_pinned'];


            if (isset($tweet['entities'])) {

                $streakTweet->entities = json_encode($tweet['entities']);
            }


            if (isset($tweet['quoted_status'])) {

                $streakTweet->quoted_status = json_encode($tweet['quoted_status']);
            }

            $streakTweet->streak_id = $streak->id;

            $streakTweet->last_time_tweet_was_fetched = Carbon::now();

            $streakTweet->search_term = $streak->hashtags[self::BUILD_IN_PUBLIC];

            $streakTweet->save();
        };

        Log::info($streak->first_time);

        $this->isFirsTimeFetchingTrails($streak);
    }




    private function getUrlForCursoredTweets(string $originalTweetsUrl, string $cursor): string
    {
        $url  = $originalTweetsUrl . "&cursor=" . $cursor;

        return $url;
    }


    private function isCursorable(array $tweet): string|bool
    {

        if (
            count($tweet['tweets']) == self::MAX_TWEET_PER_FETCH
        ) {


            return $tweet['next_cursor'];
        }

        return false;
    }

    private function isFirsTimeFetchingTrails(Streak $streak): void
    {

        if ($streak->first_time == Streak::FIRST_TIME) {

            $streak->first_time =  Streak::NOT_FIRST_TIME;

            $streak->save();

            $user = $streak->user;

            Log::info('the user was notified');

            $user->notify(new FirstStreakNotification($streak));
        }
    }
}
