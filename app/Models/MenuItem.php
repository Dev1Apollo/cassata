<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use DB;

class MenuItem extends Model
{
    use HasFactory, FilterByTenant;

    public function items()
    {
        return $this->hasMany('App\Models\MenuItem', 'parent_id')->orderby('sort', 'ASC')->where('status', 1);
    }

    public static function menu()
    {
        $items = MenuItem::with(['items' => function ($query) {
            $query->with('items');
        }])->whereNull('parent_id')->where('status', 1)->orderby('sort', 'ASC')->get()->toArray();

        return $items;
    }

    public static function modules($id = null)
    {
        $modules = DB::table('menu_items as mi')
            ->join('package_masters as pm', 'mi.id', '=', 'pm.module')
            ->whereNull('parent_id')
            ->where('status', 1)
            ->where('is_automatic', 0)
            //->where('country_name', $countryId)
            ->where('mi.id', '!=', 17)->get(['mi.id', 'pm.package_name  as name']);
        $modules = toArray($modules);
        return $modules;
    }

    public static function basemodules()
    {
        $modules = DB::table('menu_items')->whereNull('parent_id')->where('status', 1)->where('is_automatic', 0)->whereNotIn('id', [17, 121])->get();
        $modules = toArray($modules);
        return $modules;
    }

    // public static function hierarchymodules()
    // {
    //     $menus_for = ['all', 'super', 'tenant'];

    //     // Get menu items while avoiding double filtering
    //     $items = MenuItem::withoutGlobalScopes() // Remove any global scope that may affect this query
    //         ->with(['items' => function ($query) {
    //             $query->with('items');
    //         }])
    //         ->whereIn('menu_for', $menus_for)
    //         ->where('status', 1)
    //         ->orderBy('sort', 'ASC')
    //         ->get()
    //         ->toArray();

    //     return $items;
    // }

    public function newItems()
    {
        return $this->hasMany(MenuItem::class, 'parent_id', 'id')
            ->where('status', 1)
            ->orderBy('sort', 'ASC')
            ->with('items'); // Recursive self-relation for unlimited depth
    }

    public static function hierarchymodules()
    {
        $menus_for = ['all', 'super', 'tenant'];

        $items = self::withoutGlobalScopes()
            ->whereIn('menu_for', $menus_for)
            ->where('status', 1)
            ->whereNull('parent_id') // Fetch only root-level items first
            ->orderBy('sort', 'ASC')
            ->with(['newItems' => function ($query) {
                $query->withoutGlobalScopes()->with(['newItems' => function ($subQuery) {
                    $subQuery->withoutGlobalScopes()->with('newItems'); // Recursive loading
                }]);
            }])
            ->get()
            ->toArray();
        return $items;
    }

    public static function package_modules($countryId)
    {
        $modules = DB::table('menu_items as mi')
            ->join('package_masters as pm', 'mi.id', '=', 'pm.module')
            ->whereNull('parent_id')
            ->where('is_automatic', 0)
            ->where('status', 1)
            ->where('country_name', $countryId)
            ->where('mi.id', '!=', 17)->get(['mi.id', 'pm.package_name as name']);
        $modules = toArray($modules);
        return $modules;
    }
}
