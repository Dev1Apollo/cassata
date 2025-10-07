<?php

namespace App\Http\Requests\ProcessManagement\IM;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class IncidentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'ticket_number' => 'required|string|max:255',
            'reported_datetime' => 'required|date|before_or_equal:now',
            'reporting_source' => 'required|string|max:255',
            'reported_by' => 'required|exists:users,id',
            'initial_description' => 'required|string|min:30',
            'year' => 'required|integer|min:2024|max:'.date('Y'),
            'linkDocuments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,png|max:2048',
        ];

        if ($this->isMethod('patch')) {
            $rules['year'] = 'sometimes|integer|min:2024|max:'.date('Y');
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'reported_datetime.before_or_equal' => 'The reported date/time cannot be in the future.',
            'initial_description.min' => 'The initial description must be at least :min characters.',
            'linkDocuments.*.max' => 'Each document must be less than 2MB in size.',
        ];
    }

    public function prepareForValidation()
    {
        if ($this->has('reported_datetime')) {
            $this->merge([
                'reported_datetime' => Carbon::parse($this->reported_datetime)->format('Y-m-d H:i:s'),
            ]);
        }
    }
}