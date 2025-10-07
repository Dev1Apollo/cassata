<div class="page-body">
    <div class="container-fluid">
        <form id="OtherDocumentForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $Data['id'] ?? '' }}" />
            <input type="hidden" name="iso270001_Dashborad_id" value="{{ $Data['iso270001_Dashborad_id'] ?? '' }}" />
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Access Review Tracker') }}</div>
                                    <select name="Document_1" id="Document_1" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_1']) && $Data['Document_1'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_1']) && $Data['Document_1'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_1']) && $Data['Document_1'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Asset Register (with threats, probability, impact)') }}</div>
                                    <select name="Document_2" id="Document_2" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_2']) && $Data['Document_2'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_2']) && $Data['Document_2'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_2']) && $Data['Document_2'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Business Impact Analysis') }}</div>
                                    <select name="Document_3" id="Document_3" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_3']) && $Data['Document_3'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_3']) && $Data['Document_3'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_3']) && $Data['Document_3'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('External Penetration Testing (& associated risks report and remediation plans along with status)') }}</div>
                                    <select name="Document_4" id="Document_4" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_4']) && $Data['Document_4'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_4']) && $Data['Document_4'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_4']) && $Data['Document_4'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>

                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Internal Audit Calendar') }}</div>
                                    <select name="Document_5" id="Document_5" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_5']) && $Data['Document_5'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_5']) && $Data['Document_5'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_5']) && $Data['Document_5'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Internal Audit Report') }}</div>
                                    <select name="Document_6" id="Document_6" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_6']) && $Data['Document_6'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_6']) && $Data['Document_6'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_6']) && $Data['Document_6'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Internal Vulnerability Scanning (& associated risks report and remediation plans along with status)') }}</div>
                                    <select name="Document_7" id="Document_7" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_7']) && $Data['Document_7'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_7']) && $Data['Document_7'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_7']) && $Data['Document_7'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Management Review Meeting Circular') }}</div>
                                    <select name="Document_8" id="Document_8" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_8']) && $Data['Document_8'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_8']) && $Data['Document_8'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_8']) && $Data['Document_8'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Management Review Meeting Minutes') }}</div>
                                    <select name="Document_9" id="Document_9" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_9']) && $Data['Document_9'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_9']) && $Data['Document_9'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_9']) && $Data['Document_9'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Organization Structure and Roles & Responsibilities') }}</div>
                                    <select name="Document_10" id="Document_10" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_10']) && $Data['Document_10'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_10']) && $Data['Document_10'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_10']) && $Data['Document_10'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('PIA report') }}</div>
                                    <select name="Document_11" id="Document_11" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_11']) && $Data['Document_11'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_11']) && $Data['Document_11'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_11']) && $Data['Document_11'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Risk Assessment and Treatment Plan') }}</div>
                                    <select name="Document_12" id="Document_12" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_12']) && $Data['Document_12'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_12']) && $Data['Document_12'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_12']) && $Data['Document_12'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security Awareness Training Attendance tracker') }}</div>
                                    <select name="Document_13" id="Document_13" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_13']) && $Data['Document_13'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_13']) && $Data['Document_13'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_13']) && $Data['Document_13'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security Awareness Training Calendar') }}</div>
                                    <select name="Document_14" id="Document_14" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_14']) && $Data['Document_14'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_14']) && $Data['Document_14'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_14']) && $Data['Document_14'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security Incident (Breach) Reports') }}</div>
                                    <select name="Document_15" id="Document_15" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_15']) && $Data['Document_15'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_15']) && $Data['Document_15'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_15']) && $Data['Document_15'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security incident Tracker') }}</div>
                                    <select name="Document_16" id="Document_16" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_16']) && $Data['Document_16'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_16']) && $Data['Document_16'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_16']) && $Data['Document_16'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security Non-compliance report') }}</div>
                                    <select name="Document_17" id="Document_17" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_17']) && $Data['Document_17'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_17']) && $Data['Document_17'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_17']) && $Data['Document_17'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Third Party - Self Assessment Questionnaire') }}</div>
                                    <select name="Document_18" id="Document_18" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_18']) && $Data['Document_18'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_18']) && $Data['Document_18'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_18']) && $Data['Document_18'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Third party control effectiveness report (by the 3rd party\'s indepent auditor)') }}</div>
                                    <select name="Document_19" id="Document_19" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_19']) && $Data['Document_19'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_19']) && $Data['Document_19'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_19']) && $Data['Document_19'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Third party list and assessment plan (calendar)') }}</div>
                                    <select name="Document_20" id="Document_20" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['Document_20']) && $Data['Document_20'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['Document_20']) && $Data['Document_20'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['Document_20']) && $Data['Document_20'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <input name="module_name" id="module_name" type="hidden" class="form-control" />
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>