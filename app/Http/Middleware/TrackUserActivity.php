<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    const DEBOUNCE_SECONDS = 120; // 2 minutes

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $this->debouncedUpdateActivity($request->user());
        }

        return $next($request);
    }

    private function debouncedUpdateActivity(User $user)
    {
        $cacheKey = "user_activity_{$user->id}";

        if (! Cache::has($cacheKey)) {
            // Update activity and set cache for debounce period
            $user->update(['last_activity_at' => now()]);
            Cache::put($cacheKey, true, self::DEBOUNCE_SECONDS);
        }
    }
}
