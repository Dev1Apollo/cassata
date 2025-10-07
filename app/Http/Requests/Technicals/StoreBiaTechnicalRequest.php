<?php

namespace App\Http\Requests\Technicals;

use Illuminate\Foundation\Http\FormRequest;

class StoreBiaTechnicalRequest extends FormRequest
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
            'vapt_finding_ID' => 'bail|required|max:50',
            'vulnerability_name' => 'bail|required|max:255',
            'asset_affected' => 'bail|required|max:1000',
            'business_function_impacted' => 'bail|required|max:1000',
            'operational_impact' => 'bail|required|max:1000',
            'financial_impact' => 'bail|required|max:1000',
            'reputational_impact' => 'bail|required|max:1000',
            'regulatory_compliance_impact' => 'bail|required|max:1000',
            //'recovery_time_objective' => 'bail|required|max:1000',
            //'recovery_point_objective' => 'bail|required|max:1000',
            'risk_level' => 'bail|required|max:1000',
            'mitigation_priority' => 'bail|required|max:1000'
        ];
    }
}
