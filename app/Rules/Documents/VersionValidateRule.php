<?php

namespace App\Rules\Documents;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use App\Models\Document;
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

    public function passes($attribute, $value){
    	$data = $_REQUEST;
        // /echo "<pre>"; print_r($data); die;
    	$document_version = Document::where(['tenant_id'=>auth()->user()->tenant_id,'document_id'=>$data['document_id'],'version'=>$data['version']]);
        if(isset($data['document']) && !empty($data['document'])){
            $document_version = $document_version->where('id','!=',$data['document']);
        }
        $document_version = $document_version->count();
    	if($document_version >0){
    		$this->error_message = "The document version has already been linked with Document id (".$data['document_id'].")";
    		return false;
    	}
    	return true;
    }

    public function message()
    {
        return $this->error_message;
    }
}
