<?php

namespace App\Http\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Documents\VersionValidateRule;
class UpdateDocumentRequest extends FormRequest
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
           'creation_type' => 'bail|required|in:edit',
            'document_name' => 'bail|required',
            'document_id' => 'bail|required',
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
