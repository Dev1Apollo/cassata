<?php

namespace App\Http\Requests\ProcessManagement\AM;

use Illuminate\Foundation\Http\FormRequest;

class ImportAssetManagementRequest extends FormRequest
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
            'excelFile' => 'bail|required|file|mimes:xlsx,xls,csv|max:2048',
        ];
    }

    /**
     * Customize the error messages for validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'excelFile.required' => 'The Excel file is required.',
            'excelFile.file' => 'The file must be a valid file.',
            'excelFile.mimes' => 'The file must be of type: xlsx, xls, or csv.',
            'excelFile.max' => 'The file size must not exceed 2MB.',
        ];
    }
}
