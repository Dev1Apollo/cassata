<div class="page-body">
    <div class="container-fluid">
        <form id="proceduresForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            <input type="hidden" name="id" value="{{ $Data['id'] ?? '' }}" />
            <input type="hidden" name="iso270001_Dashborad_id" value="{{ $Data['iso270001_Dashborad_id'] ?? '' }}" />
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Access Control Procedure') }}</div>
                                    <select name="procedures_1" id="procedures_1" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_1']) && $Data['procedures_1'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_1']) && $Data['procedures_1'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_1']) && $Data['procedures_1'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Access Review Management Procedure') }}</div>
                                    <select name="procedures_2" id="procedures_2" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_2']) && $Data['procedures_2'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_2']) && $Data['procedures_2'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_2']) && $Data['procedures_2'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Business Continuity Plan') }}</div>
                                    <select name="procedures_3" id="procedures_3" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_3']) && $Data['procedures_3'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_3']) && $Data['procedures_3'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_3']) && $Data['procedures_3'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Business Impact Analysis') }}</div>
                                    <select name="procedures_4" id="procedures_4" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_4']) && $Data['procedures_4'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_4']) && $Data['procedures_4'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_4']) && $Data['procedures_4'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>

                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Change Management Procedure') }}</div>
                                    <select name="procedures_5" id="procedures_5" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_5']) && $Data['procedures_5'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_5']) && $Data['procedures_5'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_5']) && $Data['procedures_5'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Communication Procedure') }}</div>
                                    <select name="procedures_6" id="procedures_6" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_6']) && $Data['procedures_6'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_6']) && $Data['procedures_6'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_6']) && $Data['procedures_6'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Control Effectiveness Measurement Procedure & Metrics') }}</div>
                                    <select name="procedures_7" id="procedures_7" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_7']) && $Data['procedures_7'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_7']) && $Data['procedures_7'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_7']) && $Data['procedures_7'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Backup & Restoration Procedure') }}</div>
                                    <select name="procedures_8" id="procedures_8" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_8']) && $Data['procedures_8'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_8']) && $Data['procedures_8'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_8']) && $Data['procedures_8'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Disaster Recovery Plan') }}</div>
                                    <select name="procedures_9" id="procedures_9" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_9']) && $Data['procedures_9'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_9']) && $Data['procedures_9'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_9']) && $Data['procedures_9'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Human Resource Procedure') }}</div>
                                    <select name="procedures_10" id="procedures_10" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_10']) && $Data['procedures_10'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_10']) && $Data['procedures_10'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_10']) && $Data['procedures_10'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Information Labelling & Handling Procedure') }}</div>
                                    <select name="procedures_11" id="procedures_11" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_11']) && $Data['procedures_11'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_11']) && $Data['procedures_11'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_11']) && $Data['procedures_11'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Internal Audit Procedure') }}</div>
                                    <select name="procedures_12" id="procedures_12" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_12']) && $Data['procedures_12'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_12']) && $Data['procedures_12'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_12']) && $Data['procedures_12'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Management Review Procedure') }}</div>
                                    <select name="procedures_13" id="procedures_13" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_13']) && $Data['procedures_13'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_13']) && $Data['procedures_13'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_13']) && $Data['procedures_13'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Patch Management Procedure') }}</div>
                                    <select name="procedures_14" id="procedures_14" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_14']) && $Data['procedures_14'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_14']) && $Data['procedures_14'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_14']) && $Data['procedures_14'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('PIA Procedure') }}</div>
                                    <select name="procedures_15" id="procedures_15" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_15']) && $Data['procedures_15'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_15']) && $Data['procedures_15'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_15']) && $Data['procedures_15'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Removable Media & disposal Procedure') }}</div>
                                    <select name="procedures_16" id="procedures_16" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_16']) && $Data['procedures_16'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_16']) && $Data['procedures_16'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_16']) && $Data['procedures_16'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Risk Management Procedure - Risk Assessment and Treatment Plan') }}</div>
                                    <select name="procedures_17" id="procedures_17" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_17']) && $Data['procedures_17'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_17']) && $Data['procedures_17'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_17']) && $Data['procedures_17'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security Incident (Breach) Management Procedure') }}</div>
                                    <select name="procedures_18" id="procedures_18" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_18']) && $Data['procedures_18'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_18']) && $Data['procedures_18'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_18']) && $Data['procedures_18'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Teleworking Procedure') }}</div>
                                    <select name="procedures_19" id="procedures_19" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_19']) && $Data['procedures_19'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_19']) && $Data['procedures_19'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_19']) && $Data['procedures_19'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Third Party Risk Assessment Procedure') }}</div>
                                    <select name="procedures_20" id="procedures_20" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_20']) && $Data['procedures_20'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_20']) && $Data['procedures_20'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_20']) && $Data['procedures_20'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('User on-board / off-board Procedure') }}</div>
                                    <select name="procedures_21" id="procedures_21" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['procedures_21']) && $Data['procedures_21'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['procedures_21']) && $Data['procedures_21'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['procedures_21']) && $Data['procedures_21'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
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