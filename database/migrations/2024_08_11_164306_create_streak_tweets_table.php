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
            $table->string('tweet_id');
            $table->string('tweet_id_str');
            $table->unsignedBigInteger('streak_id');
            $table->string('twitter_username');
            $table->text('full_text')->nullable();
            $table->integer('quote_count')->default(0);
            $table->integer('reply_count')->default(0);
            $table->integer('retweet_count')->default(0);
            $table->integer('favorite_count')->default(0);
            $table->integer('views_count')->default(0);
            $table->integer('bookmark_count')->default(0);
            $table->json('tweet_media')->nullable();
            $table->string('search_term');
            $table->json('quoted_status')->nullable();
            $table->json('replies')->nullable();
            $table->dateTime('tweet_created_at');
            $table->dateTime('last_time_tweet_was_fetched');
            $table->string('source')->nullable();
            $table->boolean('truncated')->default(false);
            $table->unsignedBigInteger('in_reply_to_status_id')->nullable();
            $table->string('in_reply_to_status_id_str')->nullable();
            $table->unsignedBigInteger('in_reply_to_user_id')->nullable();
            $table->string('in_reply_to_user_id_str')->nullable();
            $table->string('in_reply_to_screen_name')->nullable();
            $table->unsignedBigInteger('quoted_status_id')->nullable();
            $table->string('quoted_status_id_str')->nullable();
            $table->boolean('is_quote_status')->default(false);
            $table->string('lang')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->json('entities')->nullable();
            $table->json('threads')->nullable();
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
