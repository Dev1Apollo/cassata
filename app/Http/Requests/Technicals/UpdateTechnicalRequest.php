<?php

namespace App\Http\Requests\Technicals;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Tenant;

class UpdateTechnicalRequest extends FormRequest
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
        $rules = [
            'Date' => 'required|date|before_or_equal:9999-12-31',
            'Report_Title' => 'bail|required|max:255',
            'type_of_report' => 'bail|required|max:255',
            'Accepted_by' => 'bail|exists:users,id',
            'Status' => 'bail|required',
        ];

        // Apply additional validation if the Baseline button is clicked
        if ($this->input('action') === 'Baseline') {
            $rules = array_merge($rules, [
                'executive_summary' => 'bail|required|max:1000',
                'assessment_scope' => 'bail|required|max:1000',
                'methodology' => 'bail|required|max:1000',
                'findings' => 'bail|required|max:1000',
                'remediation_guidance' => 'bail|required|max:1000',
                'conclusion' => 'bail|required|max:1000',
                'appendices' => 'bail|required|max:1000',
            ]);
        }

        return $rules;
    }
}
