<?php

namespace App\Http\Requests\Tenants;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Tenant;

class UpdateTenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (\Auth::user() ? true : false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tenant = Tenant::find($this->route('tenant'));
        return [
            //
            'tenant_name' => 'bail|required|max:100',
            /*'short_name' => [
                'required',
                'min:4',
                'max:4',
                Rule::unique('tenants','short_name')->ignore($tenant->short_name)
            ],*/
            'address' => 'bail|required',
            'country_id' => 'bail|required|integer',
            // 'zipcode' => 'bail|required|integer|regex:/^\d{4}$|^\d{6}$/',
            'zipcode' => 'bail|required|numeric|digits_between:4,6',
            'first_name' => 'bail|required|regex:/^[a-zA-Z]+$/|max:100',
            'last_name' => 'bail|required|regex:/^[a-zA-Z]+$/|max:100',
            'email' => [
                'required',
                'regex:/(.+)@(.+)\.(.+)/i',
                Rule::unique('users', 'email')->ignore($tenant->master_user_id)
            ],
            'logo' => 'bail|image|max:2048',
            "modules"    => "required|array|min:1",
            "modules.*"  => "required|string|distinct|min:1",
            'sector' => 'bail|required|max:100',
            'new_sku' => 'bail|required|max:100',
            'hosting_type' => 'bail|required|max:100',
        ];
    }

    public function messages()
    {
        return [
            'first_name.regex' => __('First name is invalid.'),
            'last_name.regex' => __('Last name is invalid.'),
            'zipcode.integer' => __('The ZIP code must be a number.'),
            'zipcode.digits_between' => __('The ZIP / Pin code must be between 4 or 6 digits.'),
        ];
    }
}
