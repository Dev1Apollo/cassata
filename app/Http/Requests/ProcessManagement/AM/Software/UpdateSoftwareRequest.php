<?php

namespace App\Http\Requests\ProcessManagement\AM\Software;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSoftwareRequest extends FormRequest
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
            'software_name'     => 'bail|required',
            'description'  => 'bail|required',
            'website'  => 'bail|required',
            'vendor'  => 'bail|required',
            'price'  => 'bail|required|', //regex:/^[0-9]+$/',
            'serial_number' => 'bail|required',
            'quantity'  => 'bail|required|regex:/^[0-9]+$/',
            'purchase_date'  => 'bail|required',
            'renewal_date'  => 'bail|required',
            'renewal_method'  => 'bail|required',
            'renewal_period'  => 'bail|required',
            'renewal_link'  => 'bail|required',
            //'allocation'  => 'bail|required',
            //'department'  => 'bail|required',
            'email_id_registered'  => 'bail|regex:/(.+)@(.+)\.(.+)/i',
            //'remarks'  => 'bail|required',
            'status'  => 'bail|required',
        ];
    }
}
