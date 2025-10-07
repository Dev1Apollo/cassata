<?php

namespace App\Http\Requests\User\Roles;

use Illuminate\Foundation\Http\FormRequest;
use Auth;
class UpdateRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        
        return (\Auth::user() ? true : false );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            //
            'name' => 'bail|required',
            'status' => 'bail|required',
            "permissions"    => "required|array|min:1",
            "permissions.*"  => "required|string|distinct|min:1",
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('Please enter role name')
        ];
    }
}
