<?php

namespace App\Http\Requests\ProcessManagement\AM;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetManagementRequest extends FormRequest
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
            //regex:/^[0-9]+$/',
            'asset_class'  => 'bail|required',
            'asset_category'  => 'bail|required',
            'asset_name'  => 'bail|required',
            //'serial_number'  => 'bail|required',
            //'make'  => 'bail|required',
            //'model'  => 'bail|required',
            'status'  => 'bail|required',
            'confidentiality'  => 'bail|required',
            'integrity'  => 'bail|required',
            'availability'  => 'bail|required',
            'criticality'  => 'bail|required',
            'required_security_level' => 'bail|required',
            'support'  => 'bail|required',
            'quantity'  => 'bail|required',
            //'renewal_period'  => 'bail|required',
            //'notes'  => 'bail|required',
            //'location'  => 'bail|required',
            //'date_of_update'  => 'bail|required',
            //'vendor'  => 'bail|required',
            'purchase_date'  => 'bail|required',
            //'purchase_date'  => 'bail|required|date|before_or_equal:today',
            //'remarks'  => 'bail|required'
        ];
    }
}
