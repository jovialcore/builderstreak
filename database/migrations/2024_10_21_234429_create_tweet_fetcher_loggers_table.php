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
        Schema::create('tweet_fetcher_loggers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('streak_id');
            $table->dateTime('last_fetched');
            $table->timestamps();

            $table->foreign('streak_id')->references('id')->on('streaks')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tweet_fetcher_loggers');
    }
};
