<?php

namespace App\Repositories\Tenants;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class TenantRepository.
 */

use App\Models\Tenant;
use App\Models\Department;
use App\Repositories\Users\UsersRepository;
use App\Repositories\Roles\RolesRepository;
use DB;
use App\Helpers\StorageMedia;
use App\Models\User;
use App\Models\TenantSubscription;

class TenantRepository implements TenantRepositoryInterface
{

    public function __construct(UsersRepository $user, RolesRepository $role)
    {
        $this->user = $user;
        $this->role = $role;
    }
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Tenant::with(['master_user'])->find($id)->toArray();
    }


    // public function createOrUpdate($request, $id = null)
    // {
    //     // $data = $request->all();

    //     // //Default modules to get first
    //     // $default_modules = DB::table('menu_items')->whereNull('parent_id')->where('is_automatic', 1)->pluck('id')->toArray();
    //     // $module_ids = array_merge($default_modules, $data['modules']);
    //     // $modules = DB::table('menu_items')->wherein('id', $module_ids)->get();
    //     // $modules = toArray($modules);
    //     // $allpermissions = array();
    //     // $ignore_items = array('tenants_view', 'tenants_create', 'tenants_edit', 'tenants_delete'); //need to ignore these permissions later
    //     // foreach ($modules as $module) {
    //     //     $permission_names = explode(',', $module['permission_name']);
    //     //     $permission_names = array_diff($permission_names, $ignore_items);
    //     //     $allpermissions[] = $permission_names;
    //     // }
    //     // $data['permissions'] = \Arr::flatten($allpermissions);
    //     $data = $request->all();

    //     // Process modules and get permissions
    //     $default_modules = DB::table('menu_items')->whereNull('parent_id')->where('is_automatic', 1)->pluck('id')->toArray();
    //     $module_ids = array_merge($default_modules, $data['modules']);
    //     $modules = DB::table('menu_items')->wherein('id', $module_ids)->get();
    //     $modules = toArray($modules);

    //     $allpermissions = [];
    //     $ignore_items = ['tenants_view', 'tenants_create', 'tenants_edit', 'tenants_delete'];

    //     foreach ($modules as $module) {
    //         $permission_names = explode(',', $module['permission_name']);
    //         $permission_names = array_diff($permission_names, $ignore_items);
    //         $allpermissions[] = $permission_names;
    //     }

    //     // Correct permission names before using them
    //     $data['permissions'] = $this->correctPermissions(\Arr::flatten($allpermissions));
    //     $existingPermissions = permissions();
    //     app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    //     $permissions = \Spatie\Permission\Models\Permission::query()
    //     ->select(['id', 'name', 'guard_name']) // Only fetch needed columns
    //     ->get()
    //     ->toArray();
    //     dd($existingPermissions);
    //     //echo "<pre>"; print_r($data['permissions']); die;
    //     DB::beginTransaction();
    //     if ($id) {
    //         $tenant = Tenant::find($id);
    //     } else {
    //         $tenant =  new Tenant;
    //         $tenant->short_name = strtoupper($data['short_name']);
    //     }
    //     $tenant->modules     = implode(',', $module_ids);
    //     $tenant->tenant_name = $data['tenant_name'];
    //     $tenant->website     = $data['website'];
    //     $tenant->address     = $data['address'];
    //     $tenant->country_id  = $data['country_id'];
    //     $tenant->zipcode     = $data['zipcode'];
    //     $tenant->isGovernment = isset($data['isGovernment']) && $data['isGovernment'] == "on" ? 1 : 0;
    //     $tenant->sector      = $data['sector'];
    //     $tenant->new_sku     = $data['new_sku'];
    //     $tenant->hosting_type = $data['hosting_type'];
    //     $tenant->save();

    //     TenantSubscription::whereNotIn('module_id', $data['modules'])->delete();
    //     foreach ($data['modules'] as $module_id) {
    //         $subscription = TenantSubscription::where("module_id", $module_id)->first();
    //         //->toArray();
    //         if (!$subscription) {
    //             $subscription = new TenantSubscription;
    //             $subscription->tenant_id = $tenant->id;
    //             $subscription->subscription_date = date('Y-m-d');
    //             $subscription->expiry_date = date('Y-m-d', strtotime('+1 year'));
    //             $subscription->grace_expiry_date = date('Y-m-d', strtotime('+1 year +1 month'));
    //             $subscription->module_id = $module_id;
    //             $subscription->save();
    //         }
    //     }
    //     //Create or Update User
    //     if (isset($tenant->master_user_id) && isset($tenant->master_role_id)) {
    //         //Update Roles first
    //         $request->request->add(['permissions' => $data['permissions'], 'is_automatic' => 1, 'name' => $data['first_name']]);
    //         if (($key = array_search('threat_defination_view', $data['permissions'])) !== false) {
    //             $data['permissions'][$key] = 'threat_definition_view';
    //         }
    //         if (($key = array_search('threat_defination_edit', $data['permissions'])) !== false) {
    //             $data['permissions'][$key] = 'threat_definition_edit';
    //         }
    //         $role = $this->role->createOrUpdate($request, $tenant->master_role_id);
    //         //need to pass roles name to make reporitory function works
    //         $info = $this->user->find($tenant->master_user_id);
    //         $roles = array($info['roles'][0]['name']);
    //         $request->request->add(['roles' => $roles]);
    //         $user = $this->user->createOrUpdate($request, $tenant->master_user_id);
    //     } else {
    //         //Create Roles first
    //         if (($key = array_search('threat_defination_view', $data['permissions'])) !== false) {
    //             $data['permissions'][$key] = 'threat_definition_view';
    //         }
    //         if (($key = array_search('threat_defination_edit', $data['permissions'])) !== false) {
    //             $data['permissions'][$key] = 'threat_definition_edit';
    //         }
    //         $request->request->add(['permissions' => $data['permissions'], 'tenant_id' => $tenant->id, 'is_automatic' => 1, 'name' => $data['first_name']]);
    //         $role = $this->role->createOrUpdate($request);
    //         //echo $role->name; die;
    //         //Assign roles to user now
    //         $roles = array($role->name);
    //         $request->request->add(['user_type' => 'tenant_master', 'tenant_id' => $tenant->id, 'roles' => $roles]);
    //         $user = $this->user->createOrUpdate($request);
    //     }
    //     $updates['master_user_id'] = $user->id;
    //     $updates['master_role_id'] = $role->id;
    //     if ($request->hasFile('logo')) {
    //         $folder = 'tenants/' . $tenant->id . '/logos/';
    //         $resp = StorageMedia::upload($request->file('logo'), $folder);
    //         $updates['logo'] = $folder . $resp['filename'];
    //         //We are notusing the cloudinary as of now because client wants to upload in project directory itself
    //         /*$resp = cloudinaryMediaUpload($request->file('logo'),$folder);
    //         $updates['logo'] = $resp['filename'];
    //         $updates['logo_cloudinary_id'] = $resp['cloudinary_id'];
    //         if(isset($tenant->logo_cloudinary_id) && !empty($tenant->logo_cloudinary_id)){
    //             cloudinaryDestroyMedia($tenant->logo_cloudinary_id);
    //         }*/
    //     }
    //     Tenant::where('id', $tenant->id)->update($updates);
    //     //Assign Default Departments
    //     if (isset($data['departments']) && !empty($data['departments'])) {
    //         foreach ($data['departments'] as $key => $dept) {
    //             $department = new Department;
    //             $department->tenant_id = $tenant->id;
    //             $department->name = $dept;
    //             $department->status = 1;
    //             $department->save();
    //         }
    //     }
    //     DB::commit();
    //     $tenant->user = $user;
    //     return $tenant;
    // }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        //Default modules to get first
        $default_modules = DB::table('menu_items')->whereNull('parent_id')->where('is_automatic', 1)->pluck('id')->toArray();
        $module_ids = array_merge($default_modules, $data['modules']);
        $modules = DB::table('menu_items')->wherein('id', $module_ids)->get();
        $modules = toArray($modules);
        $allpermissions = array();
        $ignore_items = array('tenants_view', 'tenants_create', 'tenants_edit', 'tenants_delete'); //need to ignore these permissions later
        foreach ($modules as $module) {
            $permission_names = explode(',', $module['permission_name']);
            $permission_names = array_diff($permission_names, $ignore_items);
            $allpermissions[] = $permission_names;
        }
        //$data['permissions'] = \Arr::flatten($allpermissions);

        $data['permissions'] = \Spatie\Permission\Models\Permission::query()
            ->pluck('name')
            ->all(); // Converts to plain array
        //dd($permissions);        
        //echo "<pre>"; print_r($data['permissions']); die;
        DB::beginTransaction();
        if ($id) {
            $tenant = Tenant::find($id);
        } else {
            $tenant =  new Tenant;
            $tenant->short_name = strtoupper($data['short_name']);
        }
        $tenant->modules     = implode(',', $module_ids);
        $tenant->tenant_name = $data['tenant_name'];
        $tenant->website     = $data['website'];
        $tenant->address     = $data['address'];
        $tenant->country_id  = $data['country_id'];
        $tenant->zipcode     = $data['zipcode'];
        $tenant->isGovernment = isset($data['isGovernment']) && $data['isGovernment'] == "on" ? 1 : 0;
        $tenant->sector      = $data['sector'];
        $tenant->new_sku     = $data['new_sku'];
        $tenant->hosting_type = $data['hosting_type'];
        $tenant->save();

        TenantSubscription::where(["tenant_id" => $tenant->id])->whereNotIn('module_id', $data['modules'])->delete();
        foreach ($data['modules'] as $module_id) {
            $subscription = TenantSubscription::where("module_id", $module_id)->where("tenant_id",$tenant->id)->first();
            //->toArray();
            if (!$subscription) {
                $subscription = new TenantSubscription;
                $subscription->tenant_id = $tenant->id;
                $subscription->subscription_date = date('Y-m-d');
                $subscription->expiry_date = date('Y-m-d', strtotime('+1 year'));
                $subscription->grace_expiry_date = date('Y-m-d', strtotime('+1 year +1 month'));
                $subscription->module_id = $module_id;
                $subscription->save();
            }
        }
        //Create or Update User
        if (isset($tenant->master_user_id) && isset($tenant->master_role_id)) {
            //Update Roles first
            $request->request->add(['permissions' => $data['permissions'], 'is_automatic' => 1, 'name' => $data['first_name']]);
            $role = $this->role->createOrUpdate($request, $tenant->master_role_id);
            //need to pass roles name to make reporitory function works
            $info = $this->user->find($tenant->master_user_id);
            $roles = array($info['roles'][0]['name']);
            $request->request->add(['roles' => $roles]);
            $user = $this->user->createOrUpdate($request, $tenant->master_user_id);
        } else {
            //Create Roles first
            $request->request->add(['permissions' => $data['permissions'], 'tenant_id' => $tenant->id, 'is_automatic' => 1, 'name' => $data['first_name']]);
            $role = $this->role->createOrUpdate($request);
            //echo $role->name; die;
            //Assign roles to user now
            $roles = array($role->name);
            $request->request->add(['user_type' => 'tenant_master', 'tenant_id' => $tenant->id, 'roles' => $roles]);
            $user = $this->user->createOrUpdate($request);
        }
        $updates['master_user_id'] = $user->id;
        $updates['master_role_id'] = $role->id;
        if ($request->hasFile('logo')) {
            $folder = 'tenants/' . $tenant->id . '/logos/';
            $resp = StorageMedia::upload($request->file('logo'), $folder);
            $updates['logo'] = $folder . $resp['filename'];
            //We are notusing the cloudinary as of now because client wants to upload in project directory itself
            /*$resp = cloudinaryMediaUpload($request->file('logo'),$folder);
            $updates['logo'] = $resp['filename'];
            $updates['logo_cloudinary_id'] = $resp['cloudinary_id'];
            if(isset($tenant->logo_cloudinary_id) && !empty($tenant->logo_cloudinary_id)){
                cloudinaryDestroyMedia($tenant->logo_cloudinary_id);
            }*/
        }
        Tenant::where('id', $tenant->id)->update($updates);
        //Assign Default Departments
        if (isset($data['departments']) && !empty($data['departments'])) {
            foreach ($data['departments'] as $key => $dept) {
                $department = new Department;
                $department->tenant_id = $tenant->id;
                $department->name = $dept;
                $department->status = 1;
                $department->save();
            }
        }
        DB::commit();
        $tenant->user = $user;
        return $tenant;
    }

    protected function correctPermissions(array $permissions): array
    {
        $corrections = [
            'threat_defination_view' => 'threat_definition_view',
            'threat_defination_edit' => 'threat_definition_edit',
            // Add other permission corrections here if needed
        ];

        return array_map(function ($permission) use ($corrections) {
            return $corrections[$permission] ?? $permission;
        }, $permissions);
    }

    public function permissions($id)
    {
        $tenant = self::find($id);
        $permissions =  array();
        foreach ($tenant['master_user']['roles'] as $role) {
            foreach ($role['permissions'] as $perm) {
                $permissions[] = $perm['name'];
            }
        }
        sort($permissions);
        return $permissions;
    }

    public function destroy($id) {}


    public function tenantSummary()
    {
        $year = "";
        if (isset($_REQUEST['year']) && is_numeric($_REQUEST['year'])) {
            $year = $_REQUEST['year'];
        }
        $tenantsQuery = Tenant::query();
        if (!empty($year)) {
            $tenantsQuery->whereYear('created_at', $year);
        }
        // Use selectRaw to get counts of users and departments
        $tenants = $tenantsQuery->selectRaw(
            'tenants.*, 
                (SELECT COUNT(*) FROM users WHERE users.tenant_id = tenants.id and user_type!="vendor") AS userCount, 
                (SELECT COUNT(*) FROM departments WHERE departments.tenant_id = tenants.id) AS tenantCount'
        )->orderBy('id', 'desc')->get();
        $total_tenants = $tenants->count();
        $documents_counts_summary = [
            'title' => 'Total Tenant',
            'value' => $total_tenants,
        ];

        $tenants_summary['tenants_list'] = $tenants->map(function ($tenant) {
            return [
                'tenant_id' => $tenant->id,
                'tenant_name' => $tenant->tenant_name,
                'tenant_location' => $tenant->address,
                'user_count' => $tenant->userCount, // This will give you the count of users
                'department_count' => $tenant->tenantCount, // This will give you the count of departments
                'modules' => $tenant->modules, // This will give you the count of departments
            ];
        });

        $tenants_summary['counts_summary'] = $documents_counts_summary;
        $moduleCounts = $this->getModule($tenants, 'getArray');

        $module_count = array();
        $module_name = array();
        foreach ($moduleCounts as $key => $modules) {
            $module_count[] = $modules['count'];
            $module_name[] = explode(" ", $modules['ModuleName']);
        }
        $tenants_summary['categories'] = $module_name;
        $tenants_summary['series'] = $module_count;

        return array("tenants_summary" => $tenants_summary);
    }

    public function tenantFetchData($id, $type)
    {
        //$tenant = Tenant::with('departments.users')->findOrFail($id);
        $data = [];
        if ($type === 'users') {
            $data = User::select('name as name', 'email as email')->withoutGlobalScopes()
                ->where(['tenant_id' => $id])
                ->where("user_type", "!=", "vendor")
                ->with('tenant')->get();
        } elseif ($type === 'modules') {
            $tenantsQuery = Tenant::where('id', $id)->orderBy('id', 'desc')->get();
            $tenants = $tenantsQuery;
            $data = $this->getModule($tenants, 'getData');
        } else {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        return response()->json($data);
    }

    public function getModule($tenants, $type)
    {
        $modules = [];
        foreach ($tenants as $tenant) {
            $modulesList = explode(",", $tenant->modules);
            if (is_array($modulesList)) {
                foreach ($modulesList as $module) {
                    if ($module == 1 || $module == 12 || $module == 17) {
                    } else {
                        $modules[] = $module;
                    }
                }
            }
        }
        if ($type == "getArray") {
            $moduleCounts = collect($modules)
                ->groupBy(fn($module) => $module)
                ->map(fn($group, $moduleId) => [
                    'count' => count($group),
                    'ModuleId' => $moduleId,
                    'ModuleName' => DB::table('menu_items')->where('id', $moduleId)->whereNotIn('id', [1, 12, 17])->value('name'),
                ])
                ->values()
                ->toArray();
        } else {
            $moduleCounts = collect($modules)
                ->groupBy(fn($module) => $module)
                ->map(fn($group, $moduleId) => [
                    'email' => count($group),
                    'ModuleId' => $moduleId,
                    'ModuleName' => DB::table('menu_items')->where('id', $moduleId)->whereNotIn('id', [1, 12, 17])->value('name'),
                ])
                ->values();
        }
        return $moduleCounts;
    }

    public function tenantUpdatePassword($request)
    {
        $data = $request->all();
        $id = $data['id'];
        $updated = \DB::table('users')->where('id', $id)->update([
            'password' => \Hash::make($data['password']),
        ]);
        if ($updated) {
            return \DB::table('users')->where('id', $id)->first();
        } else {
            throw new \Exception("Failed to update password or user not found");
        }
    }
}