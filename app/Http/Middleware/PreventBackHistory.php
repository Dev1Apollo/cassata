<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistory
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $currentUrl = \Route::getFacadeRoot()->current()->uri();
        $ignoreUrls = array('user/iso27001/internalaudit/{internalaudit}/pdf', 'user/iso27701/internalaudit/{internalaudit}/pdf', 'user/iso22301/internalaudit/{internalaudit}/pdf', 'user/privacy-services/compliance/internalaudit/{internalaudit}/pdf');
        $response = $next($request);
        // if(in_array($currentUrl,$ignoreUrls)){
        //     //nothing to do here
        // }else{
        //     return $response->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
        //         ->header('Pragma','no-cache')
        //         ->header('Expires','Sun, 02 Jan 1990 00:00:00 GMT');
        // }
        // return $response;
        if (in_array($currentUrl, $ignoreUrls) || $response instanceof BinaryFileResponse) {
            return $response;
        }

        // Add headers for regular responses
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');

        return $response;
    }
}
