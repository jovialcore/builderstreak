<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class fetchTweets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'streak:fetch-tweets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch all tweets';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //  $searchTerm = $this->argument('searchTerm');

        //  $escapedSearchTerm = escapeshellarg($searchTerm);

        $output  = shell_exec("node TweetScript/TweetSrcipt.js");


        if ($output == null) {
            $this->error("Failed to execute node.js script");
            return;
        }


        $data = json_decode($output, true);



        Log::info($data);

    

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error("Failed to parse JSON output");
            return;
        }


        try {


            foreach ($data as $tweet) {


                DB::table('streak_tweets')->insert([
                    'tweet_id' => $tweet['id'],

                    'streak_id' => 1,

                    'content' => $tweet['fullText'], // nullable 

                    'tweeter_user_id' => $tweet['user_id'],

                    'tweeter_username' => $tweet['username'],

                    'tweeter_full_name' => $tweet['full_name'], // nullable

                    'tweeter_user_description' => $tweet['user_description'], // nullable

                    'tweeter_user_like_count' => $tweet['user_like_count'], // default 0

                    'tweeter_followers_count' => $tweet['followers_count'], // default 0

                    'tweeter_followings_count' => $tweet['followings_count'], // default 0

                    'tweeter_statuses_count' => $tweet['statuses_count'], // default 0

                    'tweeter_profile_banner' => $tweet['profile_banner'], // default nullable

                    'tweeter_profile_image' => $tweet['profile_image'], // default nullable

                    'created_at' => Carbon::createFromFormat('D M d H:i:s O Y', $tweet['created_at'])->format('Y-m-d H:i:s'),

                    'updated_at' =>  Carbon::createFromFormat('D M d H:i:s O Y', $tweet['created_at'])->format('Y-m-d H:i:s'),

                    'no_of_quotes' => $tweet['no_of_quotes'], //default 0

                    'no_of_replies' => $tweet['no_of_replies'],   //default 0

                    'no_of_likes' => $tweet['no_of_likes'],   //default 0

                    'no_of_views' =>  $tweet['no_of_views'],  //default 0

                    'no_bookmarks' => $tweet['no_bookmarks'] || NULL,

                    'no_of_retweets' => $tweet['no_of_retweets'],   //default 0

                    'no_of_impressions' =>  $tweet['no_of_impressions'],   //default 0

                    'tweet_meida' => json_encode($tweet['media']), // nullable 

                    'search_term' => 'buildInPublic',
                ]);


                $this->info("Tweets fetched and saved successfully.");
            }
        } catch (\Throwable $th) {

            Log::info($th->getMessage());
        }
    }
}
