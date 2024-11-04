<?php

namespace App\Http\Middleware;

use App\Models\Streak;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OneStreakAtATimeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $streak =  Streak::where('user_id', Auth::id())->where('status', Streak::ACTIVE)->first();

        if ($streak) {
            return response(view('Errors.500'));
        }


        return $next($request);
    }
}
