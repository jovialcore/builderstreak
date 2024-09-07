<?php

namespace App\Http\Traits;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

trait FetchTweetTrait
{
    const SEARCH_TWEET_URL = 'https://api.socialdata.tools/twitter/search?query=from%3Ajovial_core+buildInPublic&type=Latest';

    private function searchTweets(): PendingRequest
    {
        // Add your Bearer token here
        return Http::withToken(config('services.social_data.key'));
    }

    public function searchResults(string $username = 'jovial_core', string $search_term = 's', string $type = 'Latest'): array|null
    {
        // Construct the search query with dynamic parameters
        $query = "from:" . $username . "+" . $search_term;
        $encodedQuery = str_replace('%2B', '+', urlencode($query));

        // Make the GET request
        $response = $this->searchTweets()->get(self::SEARCH_TWEET_URL);

        // Handle and return the response as an array
        return $response->json();
    }
}
