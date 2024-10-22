<?php

namespace App\Http\Traits;

use App\Models\Streak;
use App\Models\StreakTweet;
use App\Models\TweetFetcherLogger;
use Carbon\Carbon;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

trait FetchTweetTrait
{


    // const SEARCH_TWEET_URL = 'https://api.socialdata.tools/twitter/search?query=from%3Ajovial_core+buildInPublic+-filter%3Areplies&type=Latest';

    const SEARCH_TWEET_URL = 'https://api.socialdata.tools/twitter/search?query=from%3A';

    const MAX_TWEET_PER_FETCH =  16;

    const DEFAULT_HASHTAG = 'buildInPublic';

    private function request(): PendingRequest
    {

        return Http::withToken(config('services.social_data.key'));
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




    public function searchResults(Streak $streak): string|null
    {

        $url = $this->buildTweetSearchUrl($streak);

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


        return $this->saveToDb($tweetData, $streak->hashtags[self::DEFAULT_HASHTAG]) ? 'let him cook 👨‍🍳' : 'pheww ';
    }



    public function saveToDb(array $tweetData, string $search_term): bool
    {

        foreach ($tweetData as $tweet) {

            $streakTweet = new StreakTweet();

            $tweetConversationUrl = 'https://api.socialdata.tools/twitter/thread/' . $tweet['id'];


            if ($this->getThreads($tweetConversationUrl) != []) {

                $streakTweet->threads = json_encode($this->getThreads($tweetConversationUrl));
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

            $streakTweet->streak_id = 1;

            $streakTweet->last_time_tweet_was_fetched = Carbon::now();

            $streakTweet->search_term = $search_term;

            $status = $streakTweet->save();
        };

        $this->log($streakTweet->id, Carbon::now()->format('Y-m-d H:i:s'));

        return $status;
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


    public function log(int $streak_id, string $date): void
    {
        $logger = new TweetFetcherLogger;
        $logger->streak_id = $streak_id;
        $logger->last_fetched = $date;
        $logger->save();
    }


    private function buildTweetSearchUrl(Streak $streak,  string $type = 'Latest'): string
    {

        return self::SEARCH_TWEET_URL . $streak->username
            . '+' . $streak->hashtags[self::DEFAULT_HASHTAG]
            . '+since%3A' . $streak->created_at // start date
            . '+until%3A' . $this->getLastFetchDateForStreak($streak) // end_date range for search 
            . '+-filter%3Areplies&type=' . $type;
    }


    public function getLastFetchDateForStreak(Streak $streak): string
    {
        $logger = TweetFetcherLogger::where('streak_id', $streak->id)
            ->latest('last_fetched')
            ->first();

        if (!$logger) {
            return Carbon::now()->format('Y-m-d');
        }

        return Carbon::parse($logger->last_fetched)->addDay()->format('Y-m-d');
    }

     
    public function streakHasEnded() {
        Streak::where('end_date', '>')
    }



    public function processActiveStreaks()
    {
        return Streak::where('active', STREAK::ACTIVE)->get();
    }
}
