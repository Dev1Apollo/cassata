<?php

namespace App\Http\Requests\IsoServices;

use Illuminate\Foundation\Http\FormRequest;

class StoreCircularMrrRequest extends FormRequest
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
            //
            'mrr_type' => 'bail|required',
            'mrr_date' => 'bail|required|date_format:Y-m-d',
            'mrr_management_system' => 'bail|required',
            'mrr_meeting_Date' => 'bail|required|date_format:Y-m-d',
            'mrr_meeting_time' => 'bail|required',
            //'mrr_agenda' => 'bail|required',
        ];
    }

    public function messages()
    {
        return [
            'mrr_type.required' => __('This field is required'),
            'mrr_date.required' => __('Please select date'),
            'mrr_management_system.required' => __('This field is required'),
            'mrr_meeting_Date.required' => __('This field is required'),
            'mrr_meeting_time.required' => __('This field is required')
        ];
    }
}
