<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use App\Models\User;

class LoginValidatorRule implements Rule
{
    protected $errorMessage = 'You have entered the wrong username or password!';
    /**
     * Create a new rule instance.
     *
     * @return void
     */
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

    public function passes($attribute, $value)
    {
        $data = $_REQUEST;
        $user  = User::where('username', $data['username'])->where('status', 1)->first();
        if (!$user) {
            // User not found
            $this->errorMessage = 'You have entered the wrong username or password!';
            return false;
        }

        if ($user->status != 1) {
            // User exists but is inactive
            $this->errorMessage = 'Your account is inactive. Please contact support!';
            return false;
        }

        if (!password_verify($data['password'], $user->password)) {
            // Incorrect password
            $this->errorMessage = 'You have entered the wrong username or password!';
            return false;
        }

        // Everything is correct, log the user in
        \Auth::loginUsingId($user->id);
        return true;

        // if(is_object($user)){
        //     if (password_verify($data['password'], $user->password)) {
        //         \Auth::loginusingid($user->id);
        //         return true;
        //     }else{
        //         return false;
        //     }
        //     /*if(\Auth::attempt(['username' => $data['username'],'password' => $data['password']])){
        //     	return true;
        //     }else{
        //     	return false;
        //     }*/
        // }else{
        //     return false;
        // }
    }

    public function message()
    {
        return $this->errorMessage;
    }
}
