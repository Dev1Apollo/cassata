<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\TwoStepVerificationValidateRule;
class TwoStepVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
            "code"    => "required|array|min:1",
            "code.*"  => "required|string|min:1",
            'user_id' => [
                'bail',
                'required',
                new TwoStepVerificationValidateRule()
            ],
        ];
    }
}
