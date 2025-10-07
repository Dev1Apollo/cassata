<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use App\Models\User;
use App\Models\Department;
class ImportUserValidateRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public $error_message;
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */

    public function passes($attribute, $value){
    	$data = file(request()->file);
        if(count($data) > 201){
            $this->error_message = "You can import maximum 200 users at once";
            return false;
        }else if(count($data) <=1){
            $this->error_message = "Please import atleast one user";
            return false;
        }else{
            $chunks = array_chunk($data, 100);
            $all_emails = array();
            $tenant_departments = Department::where('status',1)->pluck('id','name')->toArray();
            $tenant_users = User::pluck('id','email')->toArray();
            $tenant_empids = User::pluck('id','emp_id')->toArray();
            foreach($chunks as $key => $chunk) {
                $data = array_map('str_getcsv', $chunk);
                if ($key === 0) {
                    $header = $data[0];
                    $defaultHeaders = array('Employee Id','First Name','Middle Name','Last Name','Email','Department');
                    foreach($defaultHeaders as $head){
                        if(!in_array($head,$header)){
                            $this->error_message = "Your csv must contains the Employee Id, First Name, Middle Name, Last Name, Email and Department heads without spaces";
                            return false;
                        }
                    }
                    unset($data[0]);
                }
                foreach($data as $userinfo){
                    $all_emails[] = $userinfo[4];
                    if(!filter_var($userinfo[4], FILTER_VALIDATE_EMAIL)){
                        $this->error_message = $userinfo[4]." This email is not a valid email address. Please fix the error and import it again.";
                        return false;
                    }
                    if(isset($tenant_users[$userinfo[4]])){
                        $this->error_message = $userinfo[4]." email has already been taken. Please fix the error and import it again.";
                        return false;
                    }

                    if(isset($tenant_empids[$userinfo[0]])){
                        $this->error_message = $userinfo[0]." employee id has already been taken. Please fix the error and import it again.";
                        return false;
                    }

                    $user_depart = $userinfo[5];
                    if(!isset($tenant_departments[$user_depart])){
                        $this->error_message = $userinfo[5]."  department does not exists. Please fix the error and import it again.";
                        return false;
                    }
                }
            }
            $duplicate_emails = array_intersect($all_emails, array_unique(array_diff_key($all_emails, array_unique($all_emails))));
            $duplicate_emails = array_unique($duplicate_emails);
            if(!empty($duplicate_emails)){
                $this->error_message = "Duplicate emails found (".implode(',',$duplicate_emails)."). Please fix the error and import it again.";
                return false;
            }
            return true;
        }
    }

    public function message()
    {
        return $this->error_message;
    }

}
