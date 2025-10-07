<?php

namespace App\Http\Requests\User\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateUserRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            //
            'first_name' => 'bail|required|regex:/^[a-zA-Z]+$/|max:100',
            'last_name' => 'bail|required|regex:/^[a-zA-Z]+$/|max:100',
            'email' => [
                'required',
                'regex:/(.+)@(.+)\.(.+)/i',
                Rule::unique('users','email')->where('tenant_id',auth()->user()->tenant_id)->ignore($this->user)
            ],
            'emp_id' => [
                'required',
                Rule::unique('users','emp_id')->where('tenant_id',auth()->user()->tenant_id)->ignore($this->user)
            ],
            'department_id' => 'bail|required',
            "roles"    => "required|array|min:1",
            "roles.*"  => "required|string|distinct|min:1",
        ];
    }
}
