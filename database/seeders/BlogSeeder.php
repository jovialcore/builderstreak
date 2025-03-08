<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use  Illuminate\support\Str;


class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('blogs')->delete();

        $allData = [
            [
                'title' => "Happy Women's Day ",
                'content' => " Nature is often referred to as a mother, and the gift of womanhood is truly a blessing to humanity. Nurturing, caring, and navigating life—which happens to be part of the beautiful journey.\n\nTo all the amazing women out there, balancing life and their career paths, you are a true inspiration and a point of reference for us all. You are, indeed, incredible.\n\nHappy International Women’s Day from all of us at Builderstreak.",
            ],

            [
                'title' => "BuilderStreak: How Streak timeline Works",
                'content' => "Your streak on builderstreak.com has a start date and an end date. For example, when you commit to a 7-day streak, we track your progress starting from the start date (e.g., December 7, 2024) and ending on the end date",
            ],

        ];

        foreach ($allData as $key => $post) {

            $post['slug']  = Str::slug($post['title'] . '-' .Str::random(5));
            Blog::create($post);
          
        }
    }
}
