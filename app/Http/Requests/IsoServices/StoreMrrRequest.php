<?php

namespace App\Http\Requests\IsoServices;

use Illuminate\Foundation\Http\FormRequest;

class StoreMrrRequest extends FormRequest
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
            //
            'mrr_type' => 'bail|required',
            'mrr_date' => 'bail|required|date_format:Y-m-d',
            'internal_audit' => 'bail|required',
            'compliance' => 'bail|required',
            'techniques' => 'bail|required',
            'results_of_measurements' => 'bail|required',
            'it_non_it_incidents' => 'bail|required',
            'changes' => 'bail|required',
            'trends' => 'bail|required',
            'feedback' => 'bail|required',
            'business_circumstances' => 'bail|required',
            'recommendations' => 'bail|required',
            'other_points' => 'bail|required',
            'mode_of_meeting' => 'bail|required',
            "to"    => "required|array|min:1",
            "to.*"  => "required|string|distinct|min:1",
            "cc"    => "array|min:1|different:to",
            "cc.*"  => "string|distinct|min:1|different:to",
        ];
    }

    public function messages(){
        return [
            'mrr_type.required' => __('This field is required'),
            'mrr_date.required' => __('Please select date'),
            'results_of_measurements.required' => __('This field is required'),
            'it_non_it_incidents.required' => __('This field is required'),
            'changes.required' => __('This field is required'),
            'trends.required' => __('This field is required'),
            'feedback.required' => __('This field is required'),
            'business_circumstances.required' => __('This field is required'),
            'recommendations.required' => __('This field is required'),
            'other_points.required' => __('This field is required'),
            'mode_of_meeting.required' => __('This field is required')
        ];
    }
}
