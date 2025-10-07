<?php

namespace App\Rules\Charters;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use App\Models\Charter;

class VersionValidateRule implements Rule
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
        // /echo "<pre>"; print_r($data); die;
        $charter_version = Charter::where(['tenant_id' => auth()->user()->tenant_id, 'charter_id' => $data['charter_id'], 'version' => $data['version']]);
        if (isset($data['charter']) && !empty($data['charter'])) {
            $charter_version = $charter_version->where('id', '!=', $data['charter']);
        }
        $charter_version = $charter_version->count();
        if ($charter_version > 0) {
            $this->error_message = "The charter version has already been linked with Charter id (" . $data['charter_id'] . ")";
            return false;
        }
        return true;
    }

    public function message()
    {
        return $this->error_message;
    }
}
