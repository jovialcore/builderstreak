<?php

namespace App\Services;

use App\Models\Streak;
use Illuminate\Support\Facades\Auth;
use Ramsey\Uuid\Uuid;

class StreakService
{
    public function viewStreak()
    {
        return [];
    }

    public function saveStreak($request)
    {



        $data = $request->all();

        $data['user_id'] = Auth::id();

        $streak = new Streak;

        $streak->user_id = Auth::id();
        $streak->name = $request->name;
        $streak->social_media_platform = $request->social_media_platform;
        $streak->end_date = $request->end_date;
        $streak->description = $request->description;
        $streak->url_slug = (string) Uuid::uuid4();

        return $streak->save();
    }
}
