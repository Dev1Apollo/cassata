<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;
use App\Models\User;
class DbSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        
        $customSeeds = array('tenants','users','groups','roles','role_has_permissions','model_has_roles','user_groups','departments','documents','document_users','document_histories','document_groups','document_departments');
        foreach($customSeeds as $custSeed){
            DB::table($custSeed)->delete();
            $path = database_path('custom_seeds/'.$custSeed.'.sql');
            $sql_dump = \File::get($path);
            DB::connection()->getPdo()->exec($sql_dump);
            /*$process = new Process([
                'mysql',
                '-h',
                DB::getConfig('host'),
                '-u',
                DB::getConfig('username'),
                '-p' . DB::getConfig('password'),
                DB::getConfig('database'),
                '-e',
                "source $path"
            ]);
            $process->mustRun();*/
        }

        $masterusers = User::with('tenant')->where('user_type','tenant_master')->get();
        $masterusers = toArray($masterusers);
        $modules = DB::table('menu_items')->whereNull('parent_id')->get();
        $modules = toArray($modules);
        $allpermissions = array();
        $ignore_items = array('tenants_view','tenants_create','tenants_edit','tenants_delete'); //need to ignore these permissions later
        foreach($modules as $module){
            $permission_names = explode(',',$module['permission_name']);
            $permission_names = array_diff($permission_names, $ignore_items);
            $allpermissions[] = $permission_names;
        }
        $permissions = \Arr::flatten($allpermissions);
        foreach($masterusers as $user){
            $master_role_id = $user['tenant']['master_role_id'];
            $role = Role::find($master_role_id);
            $role->syncPermissions($permissions);
        }

        // Multiple Super Admin Flow
        // Define a list of usernames or emails for the super admins
        $superAdminUsers = [
            [
                'username' => 'bsrini',
                'email' => 'super2@yopmail.com',
                'first_name' => 'BJV ',
                'last_name' => 'Srinivas'
            ],
            [
                'username' => 'jricky',
                'email' => 'super3@yopmail.com',
                'first_name' => 'Rakesh',
                'last_name' => 'Jha'
            ]            
            // Add more super admins as needed
        ];
        // Step 1: Find or create the Super Admin role
        $superAdminRole = Role::firstOrCreate([
            'name' => "Super Admin",
            'nice_name' => "Super Admin",
            'role_type' => "super"
        ]);

        // Step 2: Assign necessary permissions to the Super Admin role
        $allPermissionNames = ['tenants_view', 'tenants_create', 'tenants_edit', 'tenants_delete', 'tenants_login'];
        $permissions = Permission::whereIn('name', $allPermissionNames)->get();
        $superAdminRole->syncPermissions($permissions);

        // Step 3: Find the superadmin2 user (you can change the username or email to match your setup)
        foreach ($superAdminUsers as $adminData) {
            // Find or create each super admin user by their username
            $superAdminUser = User::firstOrCreate(
                [
                    'username' => $adminData['username'],
                ],
                [
                    'user_type' => 'super',
                    'name' => $adminData['first_name'] . ' ' . $adminData['last_name'],
                    'first_name' => $adminData['first_name'],
                    'last_name' => $adminData['last_name'],
                    'email' => $adminData['email'],
                    'status' => 1,
                    'password' => \Hash::make('Cassata@2024'), // Set the password as needed
                    'last_login' => now(),
                ]
            );
        
            // Assign the Super Admin role to each user if not already assigned
            if (!$superAdminUser->hasRole($superAdminRole)) {
                $superAdminUser->assignRole($superAdminRole);
            }
        }

    }
}
