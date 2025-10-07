<?php

namespace App\Http\Requests\KSA_Compliance\Csf;

use Illuminate\Foundation\Http\FormRequest;

class CsfSpecificationSubmissionRequest extends FormRequest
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
            'csf_specification_answer_id' => [
                'bail',
            ],
            'csf_specification_notes' => [
                'bail',
                'required_if:csf_specification_answer_id,3',
            ],
            'files.*' => 'file|mimes:jpg,jpeg,png,pdf,docx,xls,doc,xlsx|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'csf_specification_notes.required_if' => 'The CSF specification notes field is required when CSF specification answer Not Implement.',
            'files.*.file' => 'The uploaded file must be a valid file.',
            'files.*.mimes' => 'The file must be a type of: jpg, jpeg, png, pdf, docx, xls, doc, xlsx.',
            'files.*.max' => 'The file size must not exceed 2MB.',
        ];
    }
}
