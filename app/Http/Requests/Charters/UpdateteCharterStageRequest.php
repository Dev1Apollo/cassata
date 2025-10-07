<?php

namespace App\Http\Requests\Charters;

use Illuminate\Foundation\Http\FormRequest;

class UpdateteCharterStageRequest extends FormRequest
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
            'status' => 'bail|required|in:accepted,rejected,approved',
            'effective_on' => 'bail|required_if:status,==,approved|nullable',
            'user_id' => 'bail|required_if:status,==,accepted|nullable'
        ];
    }


    public function messages()
    {
        return [
            'user_id.required_if' => __('Please select user from list'),
            'effective_on.required_if' => __('Please select effective date')
        ];
    }
}
