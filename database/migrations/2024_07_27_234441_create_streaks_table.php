<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('streaks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('user_id');
            $table->string('social_media_platform');
            $table->date('start_date');
            $table->date('end_date');
            $table->longText('description')->nullable();
            $table->tinyText('url_slug');
            $table->integer('status')->default(1);
            $table->integer('sharable')->default(1);
            $table->integer('first_time')->default(0);

            $table->json('hashtags'); // default hastag to monitor

            $table->datetime('sharable_activity_timestamp')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('streaks');
    }
};
