<?php

namespace App\Http\Requests\Technicals;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFindingTechnicalRequest extends FormRequest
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
        $detailIds = $this->input('id', []); // Array of IDs for each finding detail
        return [
            'asset_class' => 'bail|required|max:255',
            'Status' => 'bail|required',
            'Stage' => 'bail|required',

            'ip_address.*' => 'ip',
            'hostname.*' => 'string|max:255',
            'assessment_date.*' => 'nullable|date',
            'vulnerability_id.*' => [
                'nullable',
                'string',
                'max:16',
                // Add unique validation scoped to the current tenant
                // Rule::unique('vapt_finding_details', 'vulnerability_id')->where(function ($query) {
                //     //return $query->where('tenant_id', \Auth::user()->tenant_id);
                //     return $query->whereHas('finding', function ($q) {
                //         $q->where('tenant_id', \Auth::user()->tenant_id);
                //     });
                // })
                // function ($attribute, $value, $fail) use ($detailIds) {
                //     $index = str_replace('vulnerability_id.', '', $attribute);
                //     $currentId = $detailIds[$index] ?? null;

                //     $query = \DB::table('vapt_finding_details as vfd')
                //         ->join('vapt_findings as vf', 'vfd.vapt_id', '=', 'vf.id')
                //         ->where('vfd.vulnerability_id', $value)
                //         ->where('vf.tenant_id', \Auth::user()->tenant_id);

                //     if ($currentId) {
                //         $query->where('vfd.id', '!=', $currentId);
                //     }

                //     if ($query->exists()) {
                //         $fail("The vulnerability ID '{$value}' already exists for your tenant.");
                //     }
                // }
            ],
            'vulnerability_name.*' => 'nullable|string|max:255',
            'severity_level.*' => 'required|in:Critical,High,Medium,Low,Informational',
            'risk_score.*' => 'required|numeric',
            'affected_components.*' => 'required|string',
            'exploitability.*' => 'required|in:Easy,Moderate,Hard',
            'impact.*' => 'required|string',
            'tools_used.*' => 'required|string',
            'remediation_steps.*' => 'required|string',
            'status.*' => 'required|in:Open,In Progress,Resolved',
        ];
    }
}
