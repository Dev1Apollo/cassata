<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Rule;
class DomainNameRule implements Rule
{
    
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(
        private $caption = 'Website'
    ) {
        $this->caption = $caption;
    }  


    public function passes($attribute, $value){
        return preg_match("/^(?!:\/\/)(?=.{1,255}$)((.{1,63}\.){1,127}(?![0-9]*$)[a-z0-9-]+\.?)$/i", $value);
    }

    public function message()
    {
        return @implode('<br>', [
            "{$this->caption} - Invalid",
            "- Can start with 'http://www' or 'https://www'",
            "- Must has a domain name (google | microsoft | yahoo | .etc)",
            "- Must end with domain type (.com | .co.in | .online | .etc)",
            "- Special characters allowed: _-",
            "e.g. https://www.google.com | https://www.google.co.in"
        ]);
    }
}
