<?php

namespace App\Http\Requests\Smtp;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSmtpRequest extends FormRequest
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
            'mail_host' => 'bail|required',
            'mail_port' => 'bail|required|in:587,465,2525',
            'mail_username' => 'bail|required',
            'mail_password' => 'bail|required|min:6',
            'mail_from_address' => 'bail|required|regex:/(.+)@(.+)\.(.+)/i'
        ];
    }
}
