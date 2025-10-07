<?php

namespace App\Http\Requests\IndianCompliance\SebiCs;

use Illuminate\Foundation\Http\FormRequest;

class SebiCsBasicSubmissionRequest extends FormRequest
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
            'short_name' => 'bail|required|min:4|max:4|',
            'address' => 'bail|required',
            'SEBI_category' => 'bail|required|max:100',
            'regulated_entity' => 'bail|required|max:100',
            'category_justification' => 'bail|required|max:250',
            'reporting_authority' => 'bail|required|max:100'
        ];
    }

    public function messages()
    {
        return [
            'short_name.max' => __('Short name should be of four character'),
            'short_name.min' => __('Short name should be of four character')
        ];
    }
}
