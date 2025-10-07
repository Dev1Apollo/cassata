<?php

namespace App\Http\Requests\ChangeRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeRequestBIAStoreRequest extends FormRequest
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
            'change_request_id' => 'required|exists:change_requests,id',
            'year' => 'required|numeric',
            'department' => 'required|array',
            'department.*' => 'required|exists:departments,id',
            'health_risk_level.*' => 'required',
            'financial_risk_level.*' => 'required',
            'regulatory_risk_level.*' => 'required',
            'environmental_risk_level.*' => 'required',
            'operational_risk_level.*' => 'required',
            'reputational_risk_level.*' => 'required',
            'current_status.*' => 'required|in:Approve,Reject',
            'stakeholders_to_be_notified.*' => [
                'sometimes',
                'required_if:health_risk_level.*,Medium,High,Very High',
                'array',
                'min:1'
            ],
            'stakeholders_to_be_notified.*.*' => 'exists:users,id',
            'mitigation_plan.*' => [
                'sometimes',
                'required_if:health_risk_level.*,Medium,High,Very High',
                'string'
            ],
            'comments.*' => 'nullable|string',
            //'compliance' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'department.required' => 'At least one department is required',
            'department.*.required' => 'Department is required',
            'department.*.exists' => 'Selected department is invalid',

            'health_risk_level.*.required' => 'Health & Safety risk level is required',
            'financial_risk_level.*.required' => 'Financial risk level is required',
            'regulatory_risk_level.*.required' => 'Regulatory risk level is required',
            'environmental_risk_level.*.required' => 'Environmental risk level is required',
            'operational_risk_level.*.required' => 'Operational risk level is required',
            'reputational_risk_level.*.required' => 'Reputational risk level is required',

            'stakeholders_to_be_notified.*.required_if' => 'At least one stakeholder must be selected when risk level is not Low',
            'mitigation_plan.*.required_if' => 'Mitigation strategy is required when risk level is not Low',

            'current_status.*.required' => 'Status is required',
            'current_status.*.in' => 'Invalid status selected',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Ensure stakeholders_to_be_notified is always an array
        $stakeholders = $this->input('stakeholders_to_be_notified', []);
        foreach ($stakeholders as $key => $value) {
            if (is_string($value)) {
                $stakeholders[$key] = explode(',', $value);
            }
        }

        $this->merge([
            'stakeholders_to_be_notified' => $stakeholders,
        ]);
    }
}
