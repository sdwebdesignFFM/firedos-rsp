<?php

namespace App\Http\Middleware;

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
            return $user->gdpr_accepted_at
                ? redirect()->route('dashboard')
                : $next($request);
        }

        if ($user && !$user->gdpr_accepted_at) {
            session(['url.intended' => $request->url()]);
            return redirect()->route('gdpr.index');
        }

        return $next($request);
    }
}
