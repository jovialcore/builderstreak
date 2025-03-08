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
                'title' => "Happy International Women's Day ",
                'content' => " <p> Nature is often referred to as a mother, and the gift of womanhood is truly a blessing to humanity. Nurturing, caring, and navigating life—which happens to be part of the beautiful journey. </p>


<p>To all the amazing women out there, balancing life and their career paths, you are a true inspiration and a point of reference for us all.  </p>


<p>You are, indeed, incredible. 
</p> <p> Happy International Women’s Day! </p>.",
            ],

            [
                'title' => "BuilderStreak: How Streak timeline Works",
                'content' => "Your streak on builderstreak.com has a start date and an end date. </p> <p>For example, when you commit to a 7-day streak, we track your progress starting from the start date (e.g., December 7, 2024) and ending on the end date  (e.g., December 14, 2024). </p> That's your window to build, share, and inspire.</p> <p> We follow along using the #buildInPublic hashtag to keep an eye on your trail of progress (your tweets). Once your streak ends, we stop monitoring your updates. But don't worry—the footprints you've left behind are yours to revisit and celebrate! </p> <p> Cheers to building and auto-documenting your journey!  </p>",
            ],

        ];

        foreach ($allData as $key => $post) {

            $post['slug']  = Str::slug($post['title'] . '-' . Str::random(5));
            Blog::create($post);
        }
    }
}
