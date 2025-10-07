<?php

namespace App\Http\Requests\PackageMasters;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePackageMasterRequest extends FormRequest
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
            'country_name' => 'bail|required',
            //'currency_type' => 'bail|required|unique:package_masters',
            'currency_type' => [
                'bail',
                'required',
                Rule::unique('package_masters')->where(function ($query) {
                    return $query->where('module', $this->input('module'));
                }),
            ],
            "module"    => "required|min:1",
            'price' => 'bail|required|regex:/^[0-9]+$/',
            'tax' => 'bail|required|regex:/^[0-9]+$/'
        ];
    }

    // public function messages()
    // {
    //     return [
    //         'short_name.max' => __('Short name should be of four character'),
    //         'short_name.min' => __('Short name should be of four character')
    //     ];
    // }
}
