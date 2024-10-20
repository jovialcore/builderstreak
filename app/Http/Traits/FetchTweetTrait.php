<?php

namespace App\Http\Traits;

use App\Models\Streak;
use App\Models\StreakTweet;
use Carbon\Carbon;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

trait FetchTweetTrait
{


    const SEARCH_TWEET_URL = 'https://api.socialdata.tools/twitter/search?query=from%3Ajovial_core+buildInPublic+-filter%3Areplies&type=Latest';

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


    public function searchResults(string $username = 'jovial_core', string $search_term = 'buildInPublic', string $type = 'Latest', int $maxResults = 1000): string|null
{
    $baseUrl = 'https://api.socialdata.tools/twitter/search?query=from%3A' . urlencode($username) . '+' . urlencode($search_term) . '+-filter%3Areplies&type=' . urlencode($type);
    $allTweets = [];
    $maxId = null;

    while (count($allTweets) < $maxResults) {
        $url = $baseUrl;
        if ($maxId !== null) {
            $url .= '&max_id=' . $maxId;
        }

        $tweets = $this->searchTweet($url);

        if (empty($tweets) || !is_array($tweets)) {
            break;
        }

        foreach ($tweets as $tweet) {
            $allTweets[] = $tweet;
            if (count($allTweets) >= $maxResults) {
                break 2;  // Break both foreach and while loops
            }
        }

        if (count($tweets) > 0) {
            $maxId = end($tweets)['id'] - 1;
        } else {
            break;  // No more tweets to fetch
        }

        dd($allTweets);
    }

    return $this->saveToDb($allTweets) ? 'let him cook 👨‍🍳' : 'pheww ';
}
    public function saveToDb(array $tweetData): bool
    {


        foreach ($tweetData['tweets'] as $tweet) {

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

            $streakTweet->search_term = 'buildInPublic';

            $status = $streakTweet->save();
        };


        return $status;
    }


    private function isCursored(string $cursor)
    {

        if (isset($cursor)) {
            
        }
    }

    public function processActiveStreaks()
    {
        return Streak::where('active', STREAK::ACTIVE)->get();
    }
}
