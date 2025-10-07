<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Session;
use Illuminate\Contracts\Validation\Rule;
class TwoStepVerificationValidateRule implements Rule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    /*public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        //
    }*/

    public function passes($attribute, $value){
        $data = $_REQUEST;
        $code = implode('',$data['code']);
        if(Session::get('twoStepCode') == $code){
            return true;
        }else{
            return false;
        }
    }

    public function message()
    {
        return 'You have entered wrong verification code';
    } 
}
