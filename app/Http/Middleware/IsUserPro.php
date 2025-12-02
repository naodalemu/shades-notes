<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsUserPro
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect('/login'); // Or whatever the unauthenticated route is
        }

        $user = Auth::user();

        if (! $user->isProOrHigher()) {
            return redirect('/pricing')->with('error', 'You must be subscribed to PRO subscription to access this feature.');
        }

        return $next($request);
    }
}
