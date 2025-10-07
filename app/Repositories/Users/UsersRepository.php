<?php

namespace App\Repositories\Users;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class UsersRepository.
 */

use App\Models\User;
use App\Models\Group;
use App\Models\Tenant;
use App\Models\Department;
use Illuminate\Support\Facades\Bus;
use App\Jobs\User\ImportUserProcess;
use Spatie\Permission\Models\Role;
use App\Helpers\ConfigMailHelper;
use DB;
use Illuminate\Support\Facades\Storage;
use App\Models\ActivityLog;


class UsersRepository implements UsersRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return User::with('roles')->where("user_type", "!=", "vendor")->find($id)->toArray();
    }

    public function all()
    {
        return User::with(['department'])
            ->where('status', '1')
            ->where("user_type", "!=", "vendor")
            ->orderBy('name', 'asc')->get()->toArray();
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $action = "";
        if ($id) {
            $user = User::find($id);
            $action = "Users Update";
        } else {
            $user = new User;
            if(auth()->user()->id != 1){
                $user->emp_id  = $this->generateUserId();
            } else {
                $user->emp_id  = $data['short_name']. "_USER_0001";
            }
            $user->user_type = $data['user_type'];
            if (isset($data['tenant_id'])) {
                $user->tenant_id = $data['tenant_id'];
            }
            $action = "Users Create";
            /*$user->username  = "user".str_pad(mt_rand(100,99999999),8,'0',STR_PAD_LEFT);*/
        }
        $middle_name = " ";
        if (!empty($data['middle_name'])) {
            $middle_name = " " . $data['middle_name'] . " ";
        }
        $user->name   = $data['first_name'] . $middle_name . $data['last_name'];
        $user->first_name   = $data['first_name'];
        $user->middle_name   = $data['middle_name'];
        $user->last_name   = $data['last_name'];
        $user->email  = $data['email'];

        if (isset($data['password']) && !empty($data['password'])) {
            $user->password  = bcrypt($data['password']);
        }
        if (isset($data['department_id']) && !empty($data['department_id'])) {
            $user->department_id  = $data['department_id'];
        }
        $user->status = 0;
        if (isset($data['status'])) {
            $user->status = 1;
        }
        $user->save();

        $dataNew = array(
            "tableName" => "users",
            "tableAutoId" => $user->id,
            "tableMainField" => "User Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        // dd($data['roles']);
        $user->syncRoles($data['roles']);
        if (!$id) {
            $username = self::generateUserName($user);
            $user->username = $username;
        }
        if (isset($data['is_hod']) && !empty($data['is_hod'])) {
            Department::where('id', $data['department_id'])->update(['hod' => $user->id]);
        }
        return $user;
    }

    public function destroy($id)
    {
        User::where('id', $id)->delete();
    }

    public function import($data)
    {
        //Get Default roles here
        $roles = Role::where('is_default', 1)->pluck('name')->toArray();
        $groups = Group::where('is_default', 1)->pluck('id')->toArray();
        // Create an empty Batch and then dispatch it
        $batch = Bus::batch([])->dispatch();
        $chunks = array_chunk($data, 100);
        $header = [];
        $template = emailTemplate('Send Welcome User Email');
        $queue_domain = env('APP_URL');
        foreach ($chunks as $key => $chunk) {
            $mail_settings = ConfigMailHelper::getMailConfig();
            $tenant = Tenant::with(['master_user'])->find(auth()->user()->tenant_id)->toArray();
            // Get File Content and save it as an array
            $data = array_map('str_getcsv', $chunk);
            if ($key === 0) {
                $header = $data[0];
                unset($data[0]);
            }
            $batch->options['queue'] = $queue_domain;
            // add The Job to the batch
            $batch->add(new ImportUserProcess($data, $header, $roles, $groups, $tenant, $template, $mail_settings, $queue_domain));
        }
        return $batch->id;
    }


    public function generateUserName($user)
    {
        $tenant  = DB::table('tenants')->where('id', $user->tenant_id)->first();
        $latest_user = DB::table('users')->where('tenant_id', $user->tenant_id)->where('username', '!=', '')->orderby('id', 'DESC')->first();
        if (is_object($latest_user)) {
            $extract_number  = explode($tenant->short_name, $latest_user->username);
            $number = ltrim($extract_number[1], '0');
            $number = $number + 1;
            $code = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $code = "0001";
        }
        $username = $tenant->short_name . $code;
        DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        return $username;
    }


    public function usersSummary()
    {
        $year = "";
        if (isset($_REQUEST['year']) && is_numeric($_REQUEST['year'])) {
            $year = $_REQUEST['year'];
        }
        $users = User::query();
        if (!empty($year)) {
            $users = $users->whereyear('created_at', $year);
        }
        $total_users = $users->where("user_type", "!=", "vendor")->count();
        $active_users = $users->where('status', 1)
            ->where("user_type", "!=", "vendor")->count();
        // $in_active_users = $users->where('status', 0)->count();
        $in_active_users = $users->where('status', 0)
            ->where("user_type", "!=", "vendor")->count();
        $departments = Department::get()->toArray();

        $counts_summary = [
            [
                'title' => 'Total Users',
                'value' => $total_users,
            ],
            [
                'title' => 'Active Users',
                'value' => $active_users,
            ],
            [
                'title' => 'Inactive Users',
                'value' => $in_active_users,
            ],
            [
                'title' => 'Department',
                'value' => count($departments)
            ]
        ];

        $series = array();
        $dept_roles = array();
        $dept_count = array();
        $dept_name = array();
        foreach ($departments as $key => $dept) {
            $bar_labels[] = $dept['name'];
            $dept_users = User::with('roles')
                ->where("user_type", "!=", "vendor")
                ->where('department_id', $dept['id']);
            if (!empty($year)) {
                $dept_users = $dept_users->whereyear('created_at', $year);
            }
            $dept_users = $dept_users->get();
            $dept_users = toArray($dept_users);
            $user_roles = array();
            foreach ($dept_users as $ukey => $user) {
                if ($user['user_type'] != "tenant_master") {
                    $user_roles[] = array_column($user['roles'], 'id');
                }
            }
            $user_roles = \Arr::flatten($user_roles);
            //echo "<pre>"; print_r($user_roles);
            $series[$key]['x'] = $dept['name'];
            $series[$key]['y'] = count($dept_users);
            $dept_count[] = count($dept_users);
            $dept_name[] = $dept['name'];

            $dept_roles[$key]['dept_name'] = $dept['name'];
            $dept_roles[$key]['total_roles'] = count(array_unique($user_roles));
        }
        $departments_summary['dept_count'] = $dept_count;
        $departments_summary['dept_name'] = $dept_name;
        //echo "<pre>"; print_r($dept_roles); die; cassata@9876543210   cassata@qaz@#
        $departments_summary['series'] = $series;
        $departments_summary['dept_roles'] = $dept_roles;
        return array('counts_summary' => $counts_summary, 'departments_summary' => $departments_summary);
    }

    public function updateProfile($request)
    {
        $data = $request->all();
        $user = User::find(auth()->user()->id);
        $middle_name = " ";
        if (!empty($data['middle_name'])) {
            $middle_name = " " . $data['middle_name'] . " ";
        }
        $user->name   = $data['first_name'] . $middle_name . $data['last_name'];
        $user->first_name   = $data['first_name'];
        $user->middle_name   = $data['middle_name'];
        $user->last_name   = $data['last_name'];
        $user->email  = $data['email'];
        $user->save();

        $dataNew = array(
            "tableName" => "users",
            "tableAutoId" => $user->id,
            "tableMainField" => "User Management",
            "action" => "User Profile Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $user;
    }

    public function updatePassword($request)
    {
        $data = $request->all();
        $user = User::find(auth()->user()->id);
        $user->password  = \Hash::make($data['password']);
        $user->save();

        $dataNew = array(
            "tableName" => "users",
            "tableAutoId" => $user->id,
            "tableMainField" => "User Management",
            "action" => "User Password Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $user;
    }

    public function userUpdatePassword($request)
    {
        $data = $request->all();
        $user = User::find($data['id']);
        $user->password  = \Hash::make($data['password']);
        $user->save();

        $dataNew = array(
            "tableName" => "users",
            "tableAutoId" => $user->id,
            "tableMainField" => "User Management",
            "action" => "User Password Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $user;
    }

    public function userUpdateProfilePhoto($request)
    {
        $user = User::find(auth()->user()->id);
        $user->profile_photo = 'profile/' . $request->file;
        $user->save();

        $dataNew = array(
            "tableName" => "users",
            "tableAutoId" => $user->id,
            "tableMainField" => "User Management",
            "action" => "User Profile Photo Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $user;
    }

    public function generateUserId()
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = User::where(["tenant_id" => auth()->user()->tenant_id])
            ->where("user_type", "!=", "vendor")->orderby('id', 'DESC')->first();
        
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->emp_id);
            $number = ltrim($extract_number[2], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "0001";
        }
        $Report_ID = $tenant->short_name . "_USER_" . $Report_ID;
        return $Report_ID;
    }

    /**** ****/
    public function getTotalUsersList($year = '')
    {
        $query = User::where("user_type", "!=", "vendor");
        
        if (!empty($year)) {
            $query->whereYear('created_at', $year);
        }
        
        return $query->get();
    }

    public function getActiveUsersList($year = '')
    {
        $query = User::where('status', 1)
                    ->where("user_type", "!=", "vendor");
                    
        if (!empty($year)) {
            $query->whereYear('created_at', $year);
        }
        
        return $query->get();
    }

    public function getInactiveUsersList($year = '')
    {
        $query = User::where('status', 0)
                    ->where("user_type", "!=", "vendor");
                    
        if (!empty($year)) {
            $query->whereYear('created_at', $year);
        }
        
        return $query->get();
    }

    public function getdepartmentList($year = '')
    {
        $departments = Department::get();
        return $departments;
    }

}