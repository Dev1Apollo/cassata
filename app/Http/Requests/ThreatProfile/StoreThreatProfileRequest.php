<?php

namespace App\Http\Requests\ThreatProfile;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\DomainNameRule;

class StoreThreatProfileRequest extends FormRequest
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
    public function rules()
    {
        return [
            'ratings' => 'required|array',
            'options' => 'required|array',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $ratings = $this->input('ratings');
            $options = $this->input('options');

            foreach ($ratings as $columnId => $rating) {
                if (!empty($rating)) { // If a rating is selected
                    if (!isset($options[$columnId]) || !in_array("Yes", $options[$columnId])) {
                        $validator->errors()->add("options.$columnId", "At least one option must be 'Yes' for the selected rating.");
                    }
                }
            }
        });
    }
}
