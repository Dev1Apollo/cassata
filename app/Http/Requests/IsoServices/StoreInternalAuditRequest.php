<?php

namespace App\Http\Requests\IsoServices;

use Illuminate\Foundation\Http\FormRequest;

class StoreInternalAuditRequest extends FormRequest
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
            /*"audit_departments"    => "required|array|min:1",
            "audit_departments.*"  => "required|string|distinct|min:1",*/
            'report_disclaimer' => 'bail|required',
            'background' => 'bail|required',
            'internal_audit_rational' => 'bail|required',
            'internal_audit_statement' => 'bail|required',
            'internal_audit_methodology' => 'bail|required',
            'principle_of_internal_auditing' => 'bail|required',
            'scope' => 'bail|required',
            'executive_summary' => 'bail|required',
            'overall_rating' => 'bail|required',
            'department_ownership' => 'bail|required',
            'target_closure_date' => 'bail|required',
        ];
    }
}
