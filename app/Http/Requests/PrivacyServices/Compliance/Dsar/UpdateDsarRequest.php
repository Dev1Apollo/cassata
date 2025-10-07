<?php

namespace App\Http\Requests\PrivacyServices\Compliance\Dsar;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDsarRequest extends FormRequest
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
            'date_received' => 'bail|required',
            'request_type' => 'bail|required',
            'status' => 'bail|required',
            'response_sent' => 'bail|required',
            'data_subject' => 'bail|required',
            'additional_notes' => 'bail|required',
            "department_id"  => "bail|required|exists:departments,id",
            "assigned_to"  => "bail|required|exists:users,id"
        ];
    }
}
