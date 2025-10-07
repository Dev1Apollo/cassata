<?php

namespace App\Http\Requests\ProcessManagement\AM\Hardware;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHardwareRequest extends FormRequest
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
            'category'  => 'bail|required',
            'sub_category'  => 'bail|required',
            'hostname'  => 'bail|required',
            'status'  => 'bail|required',
            'sub_status'  => 'bail|required',
            'make'  => 'bail|required',
            'model'  => 'bail|required',
            'RAM'  => 'bail|required',
            'OS'  => 'bail|required',
            'insured'  => 'bail|required',
            'location'  => 'bail|required',
            // 'date_of_update'  => 'bail|required',
            'vendor'  => 'bail|required',
            'purchase_date'  => 'bail|required',
            'purchase_price'  => 'bail|required|'
            //regex:/^[0-9]+$/',
        ];
    }
}
