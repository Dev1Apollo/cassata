<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use App\Models\User;
use App\Models\Tenant;;
use App\Models\Department;;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::select("INSERT INTO `tenants` (`id`, `tenant_name`, `short_name`, `logo`, `logo_cloudinary_id`, `address`, `website`, `subdomain`, `modules`, `mail_driver`, `mail_host`, `mail_port`, `mail_encryption`, `mail_username`, `mail_password`, `mail_from_address`, `master_user_id`, `master_role_id`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
        (1, 'StarWarz', 'STAR', '', '', 'dELHI', 'abc.com', '', '1,12,17,25,31,41,61', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-08-03 05:59:22', '2024-08-31 20:16:22'),
        (2, 'Demo.Tenant', 'DEMO', 'tenants/2/logos/tree-XqVq9-1725727768.jpg', '', 'N.Delhi', 'www.DemoTenant.com', '', '1,12,17,25,31,41,61', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-09-07 22:19:28', '2024-09-07 22:33:52'),
        (3, 'Test.Tenant', 'TEST', 'tenants/3/logos/tree-oRIwB-1726171531.jpg', '', '105, Blore', 'www.testtenant.com', '', '1,12,17,25,31,41,61', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-09-13 01:35:31', '2024-09-13 01:35:31'),
        (4, 'ABC Enterprise', 'ABCE', 'tenants/4/logos/tree-1pkwY-1726330322.jpg', '', '123, Banglore', 'www.ABC.Com', '', '1,12,17,25,31,41,61', NULL, NULL, NULL, NULL, NULL, NULL, NULL,NULL, NULL, NULL, NULL, '2024-09-14 21:42:02', '2024-09-14 21:42:02')");


        $tenant_manager = User::firstOrCreate( 
            [
                'id' =>2,
                'tenant_id' =>1,
                'emp_id' =>'STAR0000',
                'user_type' =>'tenant_master',
                'name' => 'Star Warz',
                'first_name' => 'Star',
                'last_name' =>'Warz',
                'email' => 'SW-TM@yopmail.com',
                'username' => 'STAR0001',
                'status' =>1,
                'password' => bcrypt('Swtm@1234'),
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
           ]);
        $tenantManagerRole = Role::create(
            [
                'name' => "4638417226647629017251622e711f589d615d560b820a03865334a",
                "nice_name"=>"Star",
                "role_type"=>"master",
                "tenant_id"=>1,
                'role_type' => 'master',
                'guard_name' => 'web',
                'status' =>1,
                'is_default' =>0,
                'is_automatic' =>1,
                'created_by' =>1
            ]);
        $allPermissionNames = Permission::whereNotiN('name',['tenants_view','tenants_create','tenants_edit','tenants_delete','tenants_login'])->pluck('name')->toArray();
        $tenantManagerRole->givePermissionTo($allPermissionNames);
        $tenant_manager->assignRole($tenantManagerRole);
        Tenant::where('id',1)->update(['master_user_id'=>2,'master_role_id'=>2]);
        foreach (masters('department') as $key => $dept) {
            $department = new Department;
            $department->tenant_id = 1;
            $department->name = $dept['value'];
            $department->status = 1;
            $department->created_by = 2;
            $department->save();
        }
        User::where('id',2)->update(['department_id'=>4]);
        $tenant_users = [
            [
                'id' =>3,
                'tenant_id' =>1,
                'emp_id' =>'100',
                'department_id' =>4,
                'user_type' =>'tenant_user',
                'name' => 'HOD-Tech',
                'first_name' => 'HOD',
                'last_name' =>'Tech',
                'email' => 'SW-TechHead@yopmail.com',
                'username' => 'STAR0002',
                'status' =>1,
                'password' => bcrypt('Swdh@1234'),
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
            ],[
                'id' =>4,
                'tenant_id' =>1,
                'emp_id' =>'101',
                'department_id' =>4,
                'user_type' =>'tenant_user',
                'name' => 'SWDoc',
                'first_name' => 'SW',
                'last_name' =>'Doc',
                'email' => 'SWDocUploader@yopmail.com',
                'username' => 'STAR0003',
                'status' =>1,
                'password' => bcrypt('Swdocuploder@1234'),
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
            ],[
                'id' =>5,
                'tenant_id' =>1,
                'emp_id' =>'102',
                'department_id' =>4,
                'user_type' =>'tenant_user',
                'name' => 'SWDocReviewer',
                'first_name' => 'SWDoc',
                'last_name' =>'Reviewer',
                'email' => 'SWDOCReviwr@yopmail.com',
                'username' => 'STAR0004',
                'status' =>1,
                'password' => bcrypt('Swdocreviwr@123'),
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
            ],[
                'id' =>6,
                'tenant_id' =>1,
                'emp_id' =>'103',
                'department_id' =>4,
                'user_type' =>'tenant_user',
                'name' => 'SWDocAprvr',
                'first_name' => 'SWDoc',
                'last_name' =>'Aprvr',
                'email' => 'SWDocAprvr@yopmail.com',
                'username' => 'STAR0005',
                'status' =>1,
                'password' => bcrypt('Swdocaprvr@123'),
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
            ],[
                'id' =>7,
                'tenant_id' =>1,
                'emp_id' =>'104',
                'department_id' =>4,
                'user_type' =>'tenant_user',
                'name' => 'SWDocOwner',
                'first_name' => 'SWDoc',
                'last_name' =>'Owner',
                'email' => 'SWDocOwner@yopmail.com',
                'username' => 'STAR0006',
                'status' =>1,
                'password' => bcrypt('Swdocowner@123'),
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>2
            ]
        ];
        $bytes = random_bytes(20);
        $userRole = Role::create(
            [
                'name' => rand(100,99999).time().bin2hex($bytes),
                "nice_name"=>"Role 1",
                "role_type"=>"user",
                "tenant_id"=>1,
                'guard_name' => 'web',
                'status' =>1,
                'is_default' =>1,
                'is_automatic' =>0,
                'created_by' =>2
            ]);
        $userRole->givePermissionTo($allPermissionNames);
        foreach($tenant_users as $tenant_user){
            $user = User::create($tenant_user);
            $user->assignRole($userRole);
        }
        //New tenant fr testing
        $tenant_manager = User::firstOrCreate( 
            [
                'id' =>8,
                'tenant_id' =>2,
                'emp_id' =>'Demo0000',
                'user_type' =>'tenant_master',
                'name' => 'Demo Tenant',
                'first_name' => 'Demo',
                'last_name' =>'Tenant',
                'email' => 'Demotenant@yopmail.com',
                'username' => 'DEMO0001',
                'status' =>1,
                'password' => '$2y$12$.4hu7FfVRuWNiDC51fWc2uMvvT33IojBor8lMAGR88Zhwbwp/o49W',
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
           ]);
        $tenantManagerRole = Role::create(
            [
                'name' => "745331725727768982854fa1d305c9b1e3314aa843a47c6f71f6608",
                "nice_name"=>"Demo",
                "role_type"=>"master",
                "tenant_id"=>2,
                'role_type' => 'master',
                'guard_name' => 'web',
                'status' =>1,
                'is_default' =>0,
                'is_automatic' =>1,
                'created_by' =>1
            ]);
        $allPermissionNames = Permission::whereNotiN('name',['tenants_view','tenants_create','tenants_edit','tenants_delete','tenants_login'])->pluck('name')->toArray();
        $tenantManagerRole->givePermissionTo($allPermissionNames);
        $tenant_manager->assignRole($tenantManagerRole);
        Tenant::where('id',2)->update(['master_user_id'=>8,'master_role_id'=>4]);
        foreach (masters('department') as $key => $dept) {
            $department = new Department;
            $department->tenant_id = 2;
            $department->name = $dept['value'];
            $department->status = 1;
            $department->created_by = 1;
            $department->save();
        }
        User::where('id',8)->update(['department_id'=>10]);


        $tenant_manager = User::firstOrCreate( 
            [
                'id' =>9,
                'tenant_id' =>3,
                'emp_id' =>'Test0000',
                'user_type' =>'tenant_master',
                'name' => 'Test Tenant',
                'first_name' => 'Test',
                'last_name' =>'Tenant',
                'email' => 'test.tenant@yopmail.com',
                'username' => 'TEST0001',
                'status' =>1,
                'password' => '$2y$12$VOoYZEEojstBWU2iQTPa9usC5kOZDSmNqIYjNmRaty.DQzTpPdPTi',
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
           ]);
        $tenantManagerRole = Role::create(
            [
                'name' => "9861726171531cf002ecc3433f0fa78da82cb66910f4cc273f323",
                "nice_name"=>"Test",
                "role_type"=>"master",
                "tenant_id"=>3,
                'role_type' => 'master',
                'guard_name' => 'web',
                'status' =>1,
                'is_default' =>0,
                'is_automatic' =>1,
                'created_by' =>1
            ]);
        $allPermissionNames = Permission::whereNotiN('name',['tenants_view','tenants_create','tenants_edit','tenants_delete','tenants_login'])->pluck('name')->toArray();
        $tenantManagerRole->givePermissionTo($allPermissionNames);
        $tenant_manager->assignRole($tenantManagerRole);
        Tenant::where('id',3)->update(['master_user_id'=>9,'master_role_id'=>5]);
        foreach (masters('department') as $key => $dept) {
            $department = new Department;
            $department->tenant_id = 3;
            $department->name = $dept['value'];
            $department->status = 1;
            $department->created_by = 1;
            $department->save();
        }
        User::where('id',9)->update(['department_id'=>19]);



        $tenant_manager = User::firstOrCreate( 
            [
                'id' =>10,
                'tenant_id' =>4,
                'emp_id' =>'ABCE0000',
                'user_type' =>'tenant_master',
                'name' => 'Master ABCE',
                'first_name' => 'Master',
                'last_name' =>'ABCE',
                'email' => 'Master.ABC@yopmail.com',
                'username' => 'ABCE0001',
                'status' =>1,
                'password' => '$2y$12$siHU9AKvcELq1DgGObcl3OWrd.Na3ruaCLgCoo73zrfXhN4WfbyLu',
                'last_login' => date('Y-m-d H:i:s'),
                'created_by' =>1
           ]);
        $tenantManagerRole = Role::create(
            [
                'name' => "5326217263303226ccbeec1d22f3db1e82082c01b8d951dc5c27383",
                "nice_name"=>"Master",
                "role_type"=>"master",
                "tenant_id"=>4,
                'role_type' => 'master',
                'guard_name' => 'web',
                'status' =>1,
                'is_default' =>0,
                'is_automatic' =>1,
                'created_by' =>1
            ]);
        $allPermissionNames = Permission::whereNotiN('name',['tenants_view','tenants_create','tenants_edit','tenants_delete','tenants_login'])->pluck('name')->toArray();
        $tenantManagerRole->givePermissionTo($allPermissionNames);
        $tenant_manager->assignRole($tenantManagerRole);
        Tenant::where('id',4)->update(['master_user_id'=>10,'master_role_id'=>6]);
        foreach (masters('department') as $key => $dept) {
            $department = new Department;
            $department->tenant_id = 4;
            $department->name = $dept['value'];
            $department->status = 1;
            $department->created_by = 1;
            $department->save();
        }
        User::where('id',10)->update(['department_id'=>33]);
    }
}
