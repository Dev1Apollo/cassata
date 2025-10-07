<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.privacy_services.compliance.ropa") }}"
                        class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid">
        <form id="ropaForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($ropaDetails['id']))
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Record ID') }}</div>

                                    <input type="text" disabled readonly class="form-control" value="{{$record_id}}">
                                    <input type="hidden" name="record_id" class="refNo" value="{{$record_id}}">
                                    <input type="hidden" name="year" class="year" value="{{$year}}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Date') }}</div>
                                    <input name="date" max="9999-12-31" min="{{ date('Y-m-d') }}"
                                        onclick="this.showPicker()" type="date" class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        @if(isset($ropaDetails['date'])) value="{{$ropaDetails['date']}}" @else
                                        value="{{ now()->format('Y-m-d') }}" @endif>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <select class="form-select" name="department_id" id="department_id" required
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}" @if(isset($ropaDetails['department_id'])
                                            && $ropaDetails['department_id']==$department['id']) selected @endif>
                                            {{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('ROPA Initiator') }}</div>
                                    <input name="tia_owner" disabled type="text" value="{{ auth()->user()->name }}"
                                        class="form-control">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('ROPA Owner') }}</div>
                                    <select name="project_manager_id" class="select2" required
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(isset($ropaDetails['project_manager']) &&
                                            $ropaDetails['project_manager']==$user['id']) selected @endif>
                                            {{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('ROPA Approvar') }}</div>
                                    <select name="privacy_officer_id" class="select2" required
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        @if($user['id'] != auth()->user()->id)
                                        <option value="{{$user['id']}}" @if(isset($ropaDetails['privacy_officer']) &&
                                            $ropaDetails['privacy_officer']==$user['id']) selected @endif>
                                            {{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Process') }}</div>
                                    <select class="form-control select2" name="process_id" id="process_id"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        required>
                                        <option value="">Select Department First</option>
                                        @foreach($departmentProcesses as $process)
                                        <option value="{{$process['id']}}" @if(isset($ropaDetails['process_id']) &&
                                            $ropaDetails['process_id']==$process['id']) selected @endif>
                                            {{$process['process_name']}}</option>
                                        @endforeach
                                    </select>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Activity Description') }}</div>
                                    <textarea name="activity_name" class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        placeholder="Enter Activity"
                                        required>@if(isset($ropaDetails['activity_name'])) {{$ropaDetails['activity_name']}} @endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Controller (Organization Name)') }}
                                    </div>
                                    <textarea name="data_controller" class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        placeholder="Enter Controller"
                                        required>@if(isset($ropaDetails['data_controller'])) {{$ropaDetails['data_controller']}} @endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Processor(s) (If Applicable)') }}</div>
                                    <textarea name="data_processor" class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        placeholder="Enter Processor"
                                        required>@if(isset($ropaDetails['data_processor'])) {{$ropaDetails['data_processor']}} @endif</textarea>
                                    <!-- minlength="30"  <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Purpose(s) of Processing') }}</div>
                                    <select name="purpose_of_processing" id="purpose_of_processing_select"
                                        class="form-select"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        required>
                                        @foreach($processings as $processing)
                                        <option value="{{$processing['id']}}"
                                            @if(is_object($purposeOfProcessingSubmission) &&
                                            isset($purposeOfProcessingSubmission['value']) &&
                                            in_array($processing['id'], (array)$purposeOfProcessingSubmission['value']))
                                            selected @endif>
                                            {{$processing['name']}}
                                        </option>
                                        @endforeach
                                        <option value="Other">Other</option>
                                    </select>
                                    <div id="other_purpose_container" class="mt-2" style="display: none;">
                                        <input type="text" name="other_purpose" id="other_purpose_input"
                                            class="form-control" placeholder="Please specify purpose">
                                    </div>
                                </div>
                                <div class="col-md">

                                    <div class="form-label required">{{ __('Categories of Data Subjects') }}</div>
                                    <select name="category_of_data_subject[]" multiple
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        id="category_of_data_subject_select" class="form-select select2" required>
                                        <option value="">Please Select</option>
                                        <?php $subject = array();
                                        ?>
                                        @if(isset($categoryDataSubjectSubmission))
                                        <?php $subject = array_column($categoryDataSubjectSubmission, 'value'); ?>
                                        @endif
                                        @foreach($ropa_subjects as $subjects)
                                        <option value="{{ $subjects['id'] }}" @if(in_array($subjects['id'],$subject))
                                            selected="" @endif>{{ $subjects['name'] }}</option>
                                        @endforeach
                                        <!--<option value="Other">Other</option>-->
                                    </select>
                                    <!-- <div id="other_subject_container" class="mt-2" style="display: none;">
                                        <input type="text" name="other_subject" id="other_subject_input"
                                            class="form-control" placeholder="Please specify category">
                                    </div> -->
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Personal Data Categories') }}</div>
                                    <select name="personal_data_categories[]" multiple id="personal_data_categories"
                                        class="form-select select2"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        required>
                                        <option value="">Please Select</option>
                                        <?php $cat_value = array();
                                        ?>
                                        @if(isset($personalDataCategorySubmission))
                                        <?php $cat_value = array_column($personalDataCategorySubmission, 'cat_value'); ?>
                                        @endif
                                        @foreach($RopaPersonalDataCategories as $Categories)
                                        <option value="{{$Categories['id']}}" data-id="{{ $Categories['id'] }}"
                                            @if(in_array($Categories['id'],$cat_value)) selected="" @endif>
                                            {{$Categories['name']}}</option>
                                        @endforeach
                                    </select>
                                    <!-- <div id="custom_category_container" class="mt-2" style="display: none;">
                                        <input type="text" name="custom_personal_data_category"
                                            id="custom_personal_data_category" class="form-control"
                                            placeholder="Specify custom category">
                                    </div> -->
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Personal Data Sub-Categories') }}</div>
                                    <select name="personal_data_sub_categories[]" multiple
                                        id="personal_data_sub_categories"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        class="form-select select2" required>
                                        <option value="">Please Select</option>
                                        <?php $sub_cat = array();
                                        ?>
                                        @if(isset($categoryDataSubjectSubmission))
                                        <?php $sub_cat = array_column($personalDataSubCategorySubmission, 'sub_cat_value'); ?>
                                        @endif
                                        @foreach($RopaPersonalDataSubCategories as $Categories)
                                        <option value="{{$Categories['id']}}" @if(in_array($Categories['id'],$sub_cat))
                                            selected="" @endif>
                                            {{$Categories['name']}}</option>
                                        @endforeach
                                    </select>
                                    <!-- <div id="custom_subcategory_container" class="mt-2" style="display: none;">
                                        <input type="text" name="custom_personal_data_subcategory"
                                            id="custom_personal_data_subcategory" class="form-control"
                                            placeholder="Specify custom sub-category">
                                    </div> -->
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>

                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">
                                        {{ __('Data Fields Used')  }}</div>
                                    <input name="data_fields_used"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        type="text" placeholder="Enter Data Fields Used"
                                        value="{{ $ropaDetails['data_fields_used'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md">

                                    <div class="form-label required">{{ __('Lawful grounds for processing') }}</div>
                                    <select name="lawful_ground_processing" id="lawful_ground_processing" type="text"
                                        value="{{ $ropaDetails['lawful_ground_processing'] ?? '' }}"
                                        class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}>
                                        <option value="">Select</option>

                                        @foreach($RopaLawfulGroundProcessings as $Processing)
                                        <option value="{{$Processing['id']}}" @if($lawfulGroundProcessingSubmission &&
                                            $lawfulGroundProcessingSubmission['name']==$Processing['id']) selected
                                            @endif>
                                            {{$Processing['name']}}</option>
                                        @endforeach
                                    </select>

                                    <!-- <div id="custom_lawful_ground_container" class="mt-2" style="display: none;">
                                        <input type="text" name="custom_lawful_ground" id="custom_lawful_ground"
                                            class="form-control" placeholder="Specify lawful ground for processing">
                                    </div> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Retention Period') }}</div>
                                    <!-- <textarea name="retention_period" class="form-control"
                                        @if(isset($ropaDetails['description_of_data_transfer'])) disabled @endif
                                        placeholder="Enter Period"
                                        required>@if(isset($ropaDetails['retention_period'])) {{$ropaDetails['retention_period']}} @endif</textarea> -->
                                    <select name="retention_period" class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}>
                                        <option value="">Select Retention Period</option>
                                        <option value="Not define">Not define</option>
                                        @for ($i = 90; $i <= 3650; $i +=90) @php $years=floor($i / 365);
                                            $label=" > $i Days" ; if ($i % 365==0) { $label .=" (approx. $years Year" .
                                            ($years> 1 ? 's' : '') . ")";
                                            }
                                            @endphp
                                            <option value="{{ $i }}" @if(isset($ropaDetails['retention_period']) &&
                                                $ropaDetails['retention_period']==$i) {{ 'selected' }} @endif>
                                                {{ $label }}</option>
                                            @endfor
                                    </select>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Descried Security Measures') }}</div>
                                    <textarea name="security_measures" class="form-control"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        placeholder="Enter Measures"
                                        required>@if(isset($ropaDetails['security_measures'])) {{$ropaDetails['security_measures']}} @endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                            </div>
                            @php
                            if(!empty($ropaDetails['id'])){
                            $privacy_officer_id = ($ropaDetails['privacy_officer']);
                            $loginId = auth()->id();
                            }

                            @endphp
                            @if(!empty($loginId))
                            @if($loginId == $privacy_officer_id)
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Additional Comments/assumptions') }}</div>
                                    <textarea name="additional_comment" minlength="30" class="form-control"
                                        placeholder="Enter details..."
                                        {{ !empty($ropaDetails['additional_comment']) ? 'disabled' : '' }}>{{(!empty($ropaDetails['additional_comment'])) ? $ropaDetails['additional_comment']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Date of approval') }}</div>
                                    <input name="date_approval" onclick="this.showPicker()" max="9999-12-31" type="date"
                                        class="form-control"
                                        value="{{(!empty($ropaDetails['date_approval'])) ? $ropaDetails['date_approval']: '' }}"
                                        {{ !empty($ropaDetails['date_approval']) ? 'disabled' : '' }}>

                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="status" class="form-control">
                                        <option value="">Please select</option>
                                        <option value="under_progress"
                                            {{ isset($ropaDetails['status']) && $ropaDetails['status'] == 'under_progress' ? 'selected' : '' }}>
                                            Under Progress</option>
                                        <option value="rejected"
                                            {{ isset($ropaDetails['status']) && $ropaDetails['status'] == 'rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                        <option value="Approve"
                                            {{ isset($ropaDetails['status']) && $ropaDetails['status'] == 'approve' ? 'selected' : '' }}>
                                            Approve</option>
                                    </select>
                                </div>
                            </div>
                            @endif
                            @endif

                        </div>

                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list" style="float: inline-end;">
                                @if(!empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1)
                                @else
                                <button type="submit" value="save" name="button_action" class="btn btn-primary">
                                    Save
                                </button>
                                @endif
                                <button type="submit" name="button_action" value="next" class="btn btn-primary">
                                    Next
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>