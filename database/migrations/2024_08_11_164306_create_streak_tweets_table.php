<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('streak_tweets', function (Blueprint $table) {

            $table->id();
            $table->string('tweet_id')->unique();
            $table->unsignedBigInteger('streak_id');
            $table->text('content')->nullable();
            $table->string('tweeter_user_id');
            $table->string('tweeter_username');
            $table->string('tweeter_full_name')->nullable();
            $table->text('tweeter_user_description')->nullable();
            $table->integer('tweeter_user_like_count')->default(0);
            $table->integer('tweeter_followers_count')->default(0);
            $table->integer('tweeter_followings_count')->default(0);
            $table->integer('tweeter_statuses_count')->default(0);
            $table->string('tweeter_profile_banner')->nullable();
            $table->string('tweeter_profile_image')->nullable();
            $table->integer('no_of_quotes')->default(0);
            $table->integer('no_of_replies')->default(0);
            $table->integer('no_of_likes')->default(0);
            $table->integer('no_of_views')->default(0);
            $table->integer('no_bookmarks')->nullable();
            $table->integer('no_of_retweets')->default(0);
            $table->integer('no_of_impressions')->default(0);
            $table->json('tweet_meida')->nullable();
            $table->string('search_term');
            $table->timestamps();


            $table->foreign('streak_id')->references('id')->on('streaks')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('streak_tweets');
    }
};
