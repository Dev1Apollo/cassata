<?php

namespace App\Http\Requests\User\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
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
            'current_password' => 'bail|required|current_password',
            'password' => [
                'required',
                'min:9',
                Password::min(8)->mixedCase()->numbers()->symbols()->uncompromised(),
                'required_with:password_confirmation',
                'same:password_confirmation'
            ],
            'password_confirmation' => 'bail|required|min:9'
        ];
    }

    public function messages()
    {
        return [
            'password.regex' => __('Please enter combination uppercase and lowercase letters, numbers, and symbols.')
        ];
    }
}
