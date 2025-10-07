<?php

namespace App\Http\Requests\Technicals;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssetClassImpactTechnicalRequest extends FormRequest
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
            'asset_class' => 'bail|required|max:255',
            'status' => 'bail|required',
            'tag_vulnerability_id' => 'required|array',
            'tag_vulnerability_id.*' => 'string|max:255',
        ];
    }
}
