<?php

namespace App\Jobs\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Bus\Batchable;
use App\Jobs\User\SendWelcomeUserEmail;
use Carbon\Carbon;
use Config;
use App\Models\Department;
use DB;
class ImportUserProcess implements ShouldQueue
{
    use Batchable,Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $data;
    public $header;
    public $roles;
    public $groups;
    public $tenant;
    public $template;
    public $mail_settings;
    public $queue_domain;
    public function __construct($data,$header,$roles,$groups,$tenant,$template,$mail_settings,$queue_domain)
    {
        //
        $this->data = $data;
        $this->header = $header;
        $this->roles = $roles;
        $this->groups = $groups;
        $this->tenant = $tenant;
        $this->template = $template;
        $this->mail_settings = $mail_settings;
        $this->queue_domain = $queue_domain;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
     
        $tenant  = DB::table('tenants')->where('id',$this->tenant['id'])->first();
        $latest_user = DB::table('users')->where('tenant_id',$this->tenant['id'])->where('username','!=','')->orderby('id','DESC')->first();
        $extract_number  = explode($tenant->short_name, $latest_user->username);
        $number = ltrim($extract_number[1], '0');
        $tenant_departments = Department::where('tenant_id',$this->tenant['id'])->pluck('id','name')->toArray();
        foreach ($this->data as $info) {
            $number = ++$number;
            $code = str_pad($number, 4, "0", STR_PAD_LEFT);
            $username = $tenant->short_name.$code;
            $user = new User;
            $user->user_type = 'tenant_user';
            $user->tenant_id = $this->tenant['id'];
            $user->username  = $username;
            $user->emp_id      = $info[0];
            $user->first_name   = $info[1];
            $user->last_name   = $info[3];
            $middle_name =" ";
            if(!empty($info[2])){
                $middle_name = " ".$info[2]." ";
            }
            $user->name   = $user->first_name.$middle_name.$user->last_name;
            $user->email  = $info[4];
            $user->department_id = $tenant_departments[$info[5]]; 
            $user->status = 1;
            $user->save();
            $user->syncRoles($this->roles);
            if(!empty($this->groups)){
                $user->user_groups()->sync($this->groups);
            }
            SendWelcomeUserEmail::dispatch(toArray($user),$this->tenant,$this->template,$this->mail_settings)->delay(Carbon::now()->addSeconds(10))->onQueue($this->queue_domain);;
        }
    }
}
