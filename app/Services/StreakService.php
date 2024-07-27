<?php

namespace App\Services;

use App\Models\Streak;
use Illuminate\Support\Facades\Auth;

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

        return Streak::create($data);
    }
}
