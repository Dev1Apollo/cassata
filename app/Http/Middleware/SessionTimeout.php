<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class SessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Session::has('last_activity')) {
            $inactiveTime = now()->diffInMinutes(Session::get('last_activity'));

            if ($inactiveTime >= config('session.lifetime')) {
                Session::flush();  // Flush session if inactive for 10 minutes
                return redirect('/login')->with('message', 'Session expired due to inactivity.');
            }
        }

        // Update last activity time
        Session::put('last_activity', now());

        return $next($request);
    }
}
