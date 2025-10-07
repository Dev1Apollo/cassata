<?php

namespace App\Http\Requests\KSA_Compliance\Dmf;

use Illuminate\Foundation\Http\FormRequest;

class DmfSpecificationSubmissionRequest extends FormRequest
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
        // return [
        //     'dmf_specification_answer_id' => 'bail|required',
        //     'dmf_specification_notes' => [
        //         'bail',
        //         'required_if:dmf_specification_answer_id,2',
        //     ],
        // ];
        return [
            'dmf_specification_answer_id' => [
                'bail',
                //'required',
                //'in:1,2,3', // Replace 1, 2, 3 with the allowed values
            ],
            'dmf_specification_notes' => [
                'bail',
                'required_if:dmf_specification_answer_id,3',
            ],
            'files.*' => 'file|mimes:jpg,jpeg,png,pdf,docx,xls,doc,xlsx|max:2048',
        ];
    }

    public function messages(): array
    {
        // return [
        //     'dmf_specification_notes.required_if' => 'The DMF specification notes field is required when DMF specification answer Not Implement.',
        // ];
        return [
            // 'dmf_specification_answer_id.in' => 'The selected DMF specification answer ID is invalid.',
            'dmf_specification_notes.required_if' => 'The DMF specification notes field is required when DMF specification answer Not Implement.',
            'files.*.file' => 'The uploaded file must be a valid file.',
            'files.*.mimes' => 'The file must be a type of: jpg, jpeg, png, pdf, docx, xls, doc, xlsx.',
            'files.*.max' => 'The file size must not exceed 2MB.',
        ];
    }
}
