<?php

namespace App\Http\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Documents\OwnerValidateRule;
use App\Rules\Documents\VersionValidateRule;

class StoreDocumentRequest extends FormRequest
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
        $rules = [
            'creation_type' => 'bail|required|in:upload,create',
            'document_name' => 'bail|required',
            'document_id' => 'bail|required',
            'version' => 'bail|required',
            'version' => [
                'bail',
                'required',
                new VersionValidateRule()
            ],
            'category_id' => 'bail|required|exists:categories,id',
            'short_description' => 'bail|required',
            'classification' => 'bail|required',
            //'document_description' => 'bail|required_if:creation_type,==,create|nullable',
            'previous_version' => 'bail|required_if:creation_type,==,upload|nullable|in:Yes,No',
            'upload_date' => 'bail|required_if:creation_type,==,upload|nullable|date_format:Y-m-d',
            //'owner' => 'bail|required|exists:users,id',
            'owner' => [
                'bail',
                'required',
                'exists:users,id',
                new OwnerValidateRule()
            ],
            //'applicable' =>'bail|required|in:all,users,groups',
            'file' => 'bail|required_if:creation_type,==,upload|nullable|mimes:doc,docx,pdf,pptx|max:2048', //2 MB //docx,pdf,ppt,pptx|max:2048', // 2 MB
            'applicable_users' => 'bail|nullable|array|min:1',
            'applicable_users.*' => "bail|nullable|string",
            'applicable_groups' => 'bail|nullable|array|min:1',
            'applicable_groups.*' => "bail|nullable|string",
            'applicable_departments' => 'bail|nullable|array|min:1',
            'applicable_departments.*' => "bail|nullable|string",
            //Previous versions validation
            'versions' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'versions.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'nature' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'nature.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'prepared_date' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'prepared_date.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'prepared_by' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'prepared_by.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'prepared_designation' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'prepared_designation.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'reviewed_date' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'reviewed_date.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'reviewed_by' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'reviewed_by.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'reviewed_designation' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'reviewed_designation.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'approved_date' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'approved_date.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'approved_by' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'approved_by.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'approved_designation' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'approved_designation.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
            'released_on' => 'bail|required_if:previous_version,==,Yes|nullable|array|min:1',
            'released_on.*' => "bail|required_if:previous_version,==,Yes|nullable|string",
        ];
        $data = $_REQUEST;
        if ($data['creation_type'] == "create") {
            $data['owner'] = auth()->user()->id;
        }
        if (auth()->user()->id == $data['owner']) {
            $rules['reviewer'] = 'bail|required|exists:users,id';
        }
        return $rules;
    }

    public function messages()
    {
        $data = $this->request->all();
        $messages['applicable_groups.required_if'] = __('Please select atleast one group');
        $messages['applicable_users.required_if'] = __('Please select atleast one user');
        $messages['file.required_if'] = __('Please attach the document');
        $messages['file.max'] = __('Document must not be greater than 2 MB.');
        $messages['document_description.required_if'] = __('Document description field is required');
        if (isset($data['previous_version']) && $data['previous_version'] == "Yes") {
            foreach ($data['versions'] as $key => $val) {
                $messages['versions.' . $key . '.required_if'] = __('Please enter version');
            }
            foreach ($data['nature'] as $key => $val) {
                $messages['nature.' . $key . '.required_if'] = __('Please enter change description');
            }
            foreach ($data['prepared_date'] as $key => $val) {
                $messages['prepared_date.' . $key . '.required_if'] = __('Please enter prepared date');
            }
            foreach ($data['prepared_by'] as $key => $val) {
                $messages['prepared_by.' . $key . '.required_if'] = __('Please enter the name');
            }
            foreach ($data['prepared_designation'] as $key => $val) {
                $messages['prepared_designation.' . $key . '.required_if'] = __('Please enter the designation');
            }
            foreach ($data['reviewed_date'] as $key => $val) {
                $messages['reviewed_date.' . $key . '.required_if'] = __('Please enter reviewed date');
            }
            foreach ($data['reviewed_by'] as $key => $val) {
                $messages['reviewed_by.' . $key . '.required_if'] = __('Please enter the name');
            }
            foreach ($data['reviewed_designation'] as $key => $val) {
                $messages['reviewed_designation.' . $key . '.required_if'] = __('Please enter the designation');
            }
            foreach ($data['approved_date'] as $key => $val) {
                $messages['approved_date.' . $key . '.required_if'] = __('Please enter approved date');
            }
            foreach ($data['approved_by'] as $key => $val) {
                $messages['approved_by.' . $key . '.required_if'] = __('Please enter the name');
            }
            foreach ($data['approved_designation'] as $key => $val) {
                $messages['approved_designation.' . $key . '.required_if'] = __('Please enter the designation');
            }
            foreach ($data['released_on'] as $key => $val) {
                $messages['released_on.' . $key . '.required_if'] = __('Please enter released date');
            }
        }
        return $messages;
    }
}
