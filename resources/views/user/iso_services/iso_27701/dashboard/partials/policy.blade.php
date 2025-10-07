<div class="page-body">
    <div class="container-fluid">
        <form id="dashboardpolicyform" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            <input type="hidden" name="id" value="{{ $Data['id'] ?? '' }}" />
            <input type="hidden" name="iso270001_Dashborad_id" value="{{ $Data['iso270001_Dashborad_id'] ?? '' }}" />
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Acceptable Usage Policy') }}</div>
                                    <select name="policy_one" id="policy_one" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_one']) && $Data['policy_one'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_one']) && $Data['policy_one'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_one']) && $Data['policy_one'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Access Control Policy') }}</div>
                                    <select name="policy_two" id="policy_two" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_two']) && $Data['policy_two'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_two']) && $Data['policy_two'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_two']) && $Data['policy_two'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Asset Management Policy') }}</div>
                                    <select name="policy_three" id="policy_three" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_three']) && $Data['policy_three'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_three']) && $Data['policy_three'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_three']) && $Data['policy_three'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Backup and Restoration and Retention Policy') }}</div>
                                    <select name="policy_four" id="policy_four" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_four']) && $Data['policy_four'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_four']) && $Data['policy_four'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_four']) && $Data['policy_four'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>

                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Business Continuity & Disaster Policy') }}</div>
                                    <select name="policy_five" id="policy_five" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_five']) && $Data['policy_five'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_five']) && $Data['policy_five'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_five']) && $Data['policy_five'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Capacity Management Policy') }}</div>
                                    <select name="policy_six" id="policy_six" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_six']) && $Data['policy_six'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_six']) && $Data['policy_six'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_six']) && $Data['policy_six'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Change Management Policy') }}</div>
                                    <select name="policy_seven" id="policy_seven" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_seven']) && $Data['policy_seven'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_seven']) && $Data['policy_seven'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_seven']) && $Data['policy_seven'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Clear Desk and clear Screen Policy') }}</div>
                                    <select name="policy_eight" id="policy_eight" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_eight']) && $Data['policy_eight'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_eight']) && $Data['policy_eight'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_eight']) && $Data['policy_eight'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Cryptography Policy') }}</div>
                                    <select name="policy_nine" id="policy_nine" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_nine']) && $Data['policy_nine'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_nine']) && $Data['policy_nine'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_nine']) && $Data['policy_nine'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Classification Policy') }}</div>
                                    <select name="policy_ten" id="policy_ten" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_ten']) && $Data['policy_ten'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_ten']) && $Data['policy_ten'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_ten']) && $Data['policy_ten'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Loss Prevention Policy') }}</div>
                                    <select name="policy_eleven" id="policy_eleven" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_eleven']) && $Data['policy_eleven'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_eleven']) && $Data['policy_eleven'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_eleven']) && $Data['policy_eleven'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Email Security Policy') }}</div>
                                    <select name="policy_twelve" id="policy_twelve" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twelve']) && $Data['policy_twelve'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twelve']) && $Data['policy_twelve'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twelve']) && $Data['policy_twelve'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Human Resource Policy') }}</div>
                                    <select name="policy_thirteen" id="policy_thirteen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_thirteen']) && $Data['policy_thirteen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_thirteen']) && $Data['policy_thirteen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_thirteen']) && $Data['policy_thirteen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Incident Management Policy') }}</div>
                                    <select name="policy_fourteen" id="policy_fourteen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_fourteen']) && $Data['policy_fourteen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_fourteen']) && $Data['policy_fourteen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_fourteen']) && $Data['policy_fourteen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Mobile Device and Remote Working Policy') }}</div>
                                    <select name="policy_fifteen" id="policy_fifteen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_fifteen']) && $Data['policy_fifteen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_fifteen']) && $Data['policy_fifteen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_fifteen']) && $Data['policy_fifteen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Network Security Policy') }}</div>
                                    <select name="policy_sixteen" id="policy_sixteen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_sixteen']) && $Data['policy_sixteen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_sixteen']) && $Data['policy_sixteen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_sixteen']) && $Data['policy_sixteen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Password Management Policy') }}</div>
                                    <select name="policy_seventeen" id="policy_seventeen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_seventeen']) && $Data['policy_seventeen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_seventeen']) && $Data['policy_seventeen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_seventeen']) && $Data['policy_seventeen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Physical & Environmental Security Policy') }}</div>
                                    <select name="policy_eighteen" id="policy_eighteen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_eighteen']) && $Data['policy_eighteen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_eighteen']) && $Data['policy_eighteen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_eighteen']) && $Data['policy_eighteen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Procurement of Hardware and Software Policy') }}</div>
                                    <select name="policy_nineteen" policy_eighteen="policy_nineteen" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_nineteen']) && $Data['policy_nineteen'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_nineteen']) && $Data['policy_nineteen'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_nineteen']) && $Data['policy_nineteen'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Removable Media & Disposal Policy') }}</div>
                                    <select name="policy_twenty" id="policy_twenty" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twenty']) && $Data['policy_twenty'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twenty']) && $Data['policy_twenty'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twenty']) && $Data['policy_twenty'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>


                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Risk Management Policy') }}</div>
                                    <select name="policy_twentyone" id="policy_twentyone" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twentyone']) && $Data['policy_twentyone'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twentyone']) && $Data['policy_twentyone'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twentyone']) && $Data['policy_twentyone'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Security Incident Management Policy') }}</div>
                                    <select name="policy_twentytwo" id="policy_twentytwo" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twentytwo']) && $Data['policy_twentytwo'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twentytwo']) && $Data['policy_twentytwo'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twentytwo']) && $Data['policy_twentytwo'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Third Party Supplier Security Policy') }}</div>
                                    <select name="policy_twentythree" id="policy_twentythree" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twentythree']) && $Data['policy_twentythree'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twentythree']) && $Data['policy_twentythree'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twentythree']) && $Data['policy_twentythree'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Threat Intelligence Policy') }}</div>
                                    <select name="policy_twentyfour" id="policy_twentyfour" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twentythree']) && $Data['policy_twentythree'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twentythree']) && $Data['policy_twentythree'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twentythree']) && $Data['policy_twentythree'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Vulnerability & Patch Management Policy') }}</div>
                                    <select name="policy_twentyfive" id="policy_twentyfive" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['policy_twentyfive']) && $Data['policy_twentyfive'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['policy_twentyfive']) && $Data['policy_twentyfive'] == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['policy_twentyfive']) && $Data['policy_twentyfive'] == 'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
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