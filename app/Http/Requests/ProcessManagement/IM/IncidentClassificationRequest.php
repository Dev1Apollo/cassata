<?php

namespace App\Http\Requests\ProcessManagement\IM;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class IncidentClassificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'sometimes|exists:incidents,id',
            'analyze_assign_datetime' => 'required|date|before_or_equal:now',
            'assigned_to' => 'required|exists:users,id',
            'data_involved' => 'required|in:Yes,No',
            'personal_data_involved' => 'required_if:data_involved,Yes|in:Yes,No',
            'impacted_data_description' => 'required_if:data_involved,Yes|string|min:30',
            'productivity_impact' => 'required|in:Yes,No',
            'productivity_impact_details' => 'required_if:productivity_impact,Yes|string|min:30',
            'business_critical' => 'required|in:Yes,No',
            'incident_category' => 'required|string|max:255',
            'incident_severity' => 'required|string|max:255',
            'incident_type' => 'required|string|max:255',
            'breach_status' => 'sometimes|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'analyze_assign_datetime.before_or_equal' => 'Analysis date/time cannot be in the future.',
            'required_if' => 'This field is required when :other is :value.',
            'impacted_data_description.min' => 'Impacted data description must be at least :min characters.',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'analyze_assign_datetime' => Carbon::parse($this->analyze_assign_datetime)->format('Y-m-d H:i:s'),
        ]);
    }
}