<?php

namespace App\Http\Middleware;

use App\Models\Streak;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class StreakMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $streak = Streak::where('url_slug', $request->urlSlug)->first();

        $isOwner = Auth::check() && Auth::id() === $streak->user_id;


        if (!$streak->sharable && !$isOwner) {

            return response(view('Streak.Error.not-public'));
        }
        return $next($request);
    }
}
