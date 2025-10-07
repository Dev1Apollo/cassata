<?php

namespace App\Http\Requests\Charters;

use Illuminate\Foundation\Http\FormRequest;
use Redirect;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReviewRequest extends FormRequest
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
            'type' => 'bail|in:owner,uploader,reviewer,approver',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // Add redirection here. Errorbag and Inputs shud be available in session or can be passed here
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
