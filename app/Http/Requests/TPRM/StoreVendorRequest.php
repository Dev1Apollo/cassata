<?php

namespace App\Http\Requests\TPRM;

use Illuminate\Foundation\Http\FormRequest;

class StoreVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'otherTypeOfVendor' => 'nullable|string',
            'typeOfSubVendor' => 'required|string',
            'otherTypeOfSubVendor' => 'nullable|string',
            'vendor_criticality' => 'required|in:High,Medium,Low',
            'review_frequency' => 'required|in:Biennial (Two years),Annual,Bi Annual',
            'NDA_Status' => 'required|in:Signed,Not Signed',
            'department' => 'required|exists:departments,id',

            'vendor_name' => 'required|string|max:255',
            'vendor_website' => 'required|string|max:255',

            'vendor_contact_person' => 'required|string|max:255',
            'vendor_contact_designation' => 'required|string|max:255',
            'vendor_contact_person_number' => 'required|digits:10',
            'vendor_email' => 'required|email|max:255',

            'vendor_alt_contact_person' => 'required|string|max:255',
            'vendor_alt_contact_person_designation' => 'required|string|max:255',
            'vendor_alt_contact_person_number' => 'required|digits:10',
            'vendor_alt_contact_person_email' => 'required|email|max:255',

            'company_SPOC' => 'required|exists:users,id',

            'remarks' => 'required|string|min:30',
        ];
    }

    public function messages(): array
    {
        return [
            'typeOfVendor.required' => __('Please select a type of vendor.'),
            'otherTypeOfVendor.required_if' => __('Please specify the other vendor type.'),
            'typeOfSubVendor.required' => __('Please select a type of sub vendor.'),
            'otherTypeOfSubVendor.required_if' => __('Please specify the other sub vendor type.'),

            'vendor_name.required' => __('Vendor name is required.'),
            'vendor_contact_person.required' => __('Contact person name is required.'),
            'vendor_contact_person_number.required' => __('Contact number is required.'),
            'vendor_contact_person_number.digits_between' => __('Contact number must be between 8 and 15 digits.'),
            'vendor_contact_person_number.regex' => __('Contact number must contain only digits.'),
            'vendor_email.required' => __('Email is required.'),
            'vendor_email.email' => __('Please enter a valid email address.'),

            'vendor_criticality.required' => __('Please select vendor criticality.'),
            'review_frequency.required' => __('Please select review frequency.'),
            'NDA_Status.required' => __('Please select NDA status.'),
            'department.required' => __('Please select a department.'),
            'company_SPOC.required' => __('Please select a company SPOC.'),
        ];
    }

    public function withValidator($validator)
    {
        $validator->sometimes('otherTypeOfVendor', 'required|string', function ($input) {
            return $input->typeOfVendor === 'Others';
        });

        $validator->sometimes('otherTypeOfSubVendor', 'required|string', function ($input) {
            return $input->typeOfSubVendor === 'Others';
        });
    }
}
