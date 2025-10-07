<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class VerifyPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    	$currentUrl = Route::getFacadeRoot()->current()->uri();
    	$permission = Permission::where('url',$currentUrl)->first();
        //echo "<pre>"; print_r(json_decode(json_encode($permission),true)); die;
        if(is_object($permission)){
            if (str_contains($permission->name, 'view')) { 
                \Session::put('active',$permission->name);
            }elseif (str_contains($permission->name, 'settings')) { 
                \Session::put('active',$permission->name);
            }
            $user_permissions = user_permissions();
            if(!in_array($permission->name, $user_permissions)){
                $title = __('You have no right to access this feature.');
                \Session::flash('error',$title);
                return redirect('/user/dashboard');
            }
        }
        return $next($request);
    }
}
