<?php

namespace App\Http\Requests\Charters;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Charters\VersionValidateRule;

class UpdateCharterRequest extends FormRequest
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
            'creation_type' => 'bail|required|in:edit',
            'charter_name' => 'bail|required',
            'charter_id' => 'bail|required',
            'version' => 'bail|required',
            'version' => [
                'bail',
                'required',
                new VersionValidateRule()
            ],
            'applicable_users' => 'bail|nullable|array|min:1',
            'applicable_users.*' => "bail|nullable|string",
            'applicable_groups' => 'bail|nullable|array|min:1',
            'applicable_groups.*' => "bail|nullable|string",
            'applicable_departments' => 'bail|nullable|array|min:1',
            'applicable_departments.*' => "bail|nullable|string",
        ];
    }
}
