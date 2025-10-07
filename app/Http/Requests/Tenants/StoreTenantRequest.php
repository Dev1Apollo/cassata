<?php

namespace App\Http\Requests\Tenants;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\DomainNameRule;

class StoreTenantRequest extends FormRequest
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
        return [
            //
            'tenant_name' => 'bail|required|max:100',
            'short_name' => 'bail|required|min:4|max:4|unique:tenants,short_name',
            'address' => 'bail|required',
            'country_id' => 'bail|required|integer',
            // 'zipcode' => 'bail|required|integer|regex:/^\d{4}$|^\d{6}$/',
            'zipcode' => 'bail|required|numeric|digits_between:4,6',
            'first_name' => 'bail|required|regex:/^[a-zA-Z]+$/|max:100',
            'last_name' => 'bail|required|regex:/^[a-zA-Z]+$/|max:100',
            'email' => 'bail|required|max:100|regex:/(.+)@(.+)\.(.+)/i|unique:users,email',
            'logo' => 'bail|required|image|max:2048',
            'website' => ['required', new DomainNameRule],
            //'password' => 'bail|required|min:6',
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
            'short_name.max' => __('Short name should be of four character'),
            'short_name.min' => __('Short name should be of four character'),
            'zipcode.integer' => __('The ZIP code must be a number.'),
            'zipcode.digits_between' => __('The ZIP / Pin code must be between 4 or 6 digits.'),
        ];
    }
}
