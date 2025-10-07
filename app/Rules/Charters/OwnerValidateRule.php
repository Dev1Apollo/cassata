<?php

namespace App\Rules\Charters;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use App\Models\User;

class OwnerValidateRule implements Rule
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

    public function passes($attribute, $value)
    {
        $data = $_REQUEST;
        if ($data['creation_type'] == "upload") {
            $userid = $data['owner'];
        } else {
            $userid = auth()->user()->id;
        }
        $user = User::with(['department'])->find($userid);
        if (!isset($user->department->id)) {
            $this->error_message = "Owner Department not linked. Please contact system administrator";
            return false;
        } elseif (!isset($user->department->hod_info->id)) {
            $this->error_message = "HOD not found. Please contact system administrator";
            return false;
        }
        return true;
    }

    public function message()
    {
        return $this->error_message;
    }
}
