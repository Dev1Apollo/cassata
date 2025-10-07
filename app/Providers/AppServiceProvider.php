<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\MenuItem;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $tenant_departments = array();
                if (auth()->user()->user_type == "tenant_master" && empty(auth()->user()->department_id)) {
                    $tenant_departments = Department::get()->toArray();
                }
                $current_route = Route::getFacadeRoot()->current()->uri();
                $tinymce_routes = array('user/documents/create', 'user/iso27001/mrr/create', 'user/iso27701/mrr/create', 'user/iso22301/mrr/create', 'user/privacy-services/compliance/audit', 'user/process-management/charters/create');
                $tinymce = false;
                if (in_array($current_route, $tinymce_routes)) {
                    $tinymce = true;
                }
                $menu = MenuItem::menu();
                $user_permissions = user_permissions();
                foreach ($menu as $mkey => $menuItem) {
                    foreach ($menuItem['items'] as $ikey => $item) {
                        $permissions = explode(',', $item['permission_name']);
                        $subMenuAccess = false;
                        foreach ($permissions as $perm) {
                            if (in_array($perm, $user_permissions)) {
                                $subMenuAccess = true;
                                break;
                            }
                        }
                        if (!$subMenuAccess) {
                            unset($menu[$mkey]['items'][$ikey]);
                        }
                    }
                }
                \Config::set('user_permissions', $user_permissions);
                $user_notifications = UserNotification::where('user_id', auth()->user()->id)->where("isSeen", 0)->orderby('id', 'DESC')->limit(5)->get()->toArray();
                //echo "<pre>"; print_r($user_notifications); die;
                view()->share(array('menu' => $menu, 'user_permissions' => $user_permissions, 'tinymce' => $tinymce, 'notifications' => $user_notifications, 'tenant_departments' => $tenant_departments, 'browse_url' => $current_route));
            }
        });
    }
}
