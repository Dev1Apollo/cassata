<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RemovePublicFromUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the URL contains "/public"
        if (strpos($request->getRequestUri(), '/public') === 0) {
            // Remove "/public" from the URL
            $newUrl = preg_replace('/^\/public/', '', $request->getRequestUri());

            // Perform a 301 redirect to the new URL without "/public"
            return redirect($newUrl, 301);
        }

        // Continue processing the request if no redirection is needed
        return $next($request);
    }
}
