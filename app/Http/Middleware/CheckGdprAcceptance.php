<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckGdprAcceptance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($request->is('gdpr')) {
            return $this->shouldAcceptGdpr($user)
                ? $next($request)
                : redirect()->route('dashboard');
        }

        if ($user && $this->shouldAcceptGdpr($user)) {
            session(['url.intended' => $request->url()]);

            return redirect()->route('gdpr.index');
        }

        return $next($request);
    }

    /**
     * Check if the user should accept GDPR. First time and after 1 year.
     */
    private function shouldAcceptGdpr(User $user): bool
    {
        if (! $user->gdpr_accepted_at) {
            return true;
        }

        return $user->gdpr_accepted_at
            ->addYear()
            ->isPast();
    }
}
