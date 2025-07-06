<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Database\Factories\UserFactory;
class StreakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('streaks')->delete();

        DB::table('streaks')->insert([
            'name' => 'Building  a fullstack  app',
            'user_id' => User::factory()->create()->id,
            'social_media_platform' => 'twitter',
            'end_date' => '2024-06-05',
            'description' => 'we must build this thing',
            'url_slug' => 'b4917593-e5b6-40b9-923a-f0cf57aaacf4',
            'status' => 1,
            'sharable' => 0,
            'sharable_activity_timestamp' => null,
            'start_date' => '2024-05-30 10:18:58',
            'hashtags' => json_encode(['buildInPublic']),
            'created_at' => '2024-05-30 10:18:58',
            'updated_at'  => '2024-08-05 10:18:58',
        ]);
    }
}
