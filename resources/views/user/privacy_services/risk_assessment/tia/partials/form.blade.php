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
                    <a href="{{ route("user.risk_assessment.tia") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="TiaForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($tiaRiskDetails['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Reference Number') }}</div>

                                    <input type="text" disabled readonly class="form-control" value="{{$ref_no}}">
                                    <input type="hidden" name="ref_no" class="refNo" value="{{$ref_no}}">
                                    <input type="hidden" name="year" class="year" value="{{$year}}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Date') }}</div>
                                    <input name="date" onclick="this.showPicker()" max="9999-12-31"
                                        min="{{ date('Y-m-d') }}" type="date" class="form-control"
                                        @if(isset($tiaRiskDetails['date'])) value="{{$tiaRiskDetails['date']}}" disabled
                                        @else value="{{ now()->format('Y-m-d') }}" @endif>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <select class="form-control select2" name="department_id" required
                                        {{ !empty($tiaRiskDetails['department_id']) ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}"
                                            @if(isset($tiaRiskDetails['department_id']) &&
                                            $tiaRiskDetails['department_id']==$department['id']) selected @endif>
                                            {{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('DPIA Owner/Initiator') }}</div>
                                    <input name="tia_owner" disabled type="text" value="{{ auth()->user()->name }}"
                                        class="form-control">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Project Manager') }}</div>
                                    <select name="project_manager_id" class="select2" required
                                        {{ !empty($tiaRiskDetails['project_manager']) ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(isset($tiaRiskDetails['project_manager']) &&
                                            $tiaRiskDetails['project_manager']==$user['id']) selected @endif>
                                            {{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Privacy Officer') }}</div>
                                    <select name="privacy_officer_id" class="select2" required
                                        {{ !empty($tiaRiskDetails['privacy_officer']) ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        @if($user['id'] != auth()->user()->id)
                                        <option value="{{$user['id']}}" @if(isset($tiaRiskDetails['privacy_officer']) &&
                                            $tiaRiskDetails['privacy_officer']==$user['id']) selected @endif>
                                            {{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Description of Data Transfer') }}</div>
                                    <textarea class="form-control" minlength="30" name="description_of_data_transfer"
                                        @if(isset($tiaRiskDetails['description_of_data_transfer'])) disabled @endif
                                        placeholder="Brief description of the data being transferred and the purpose."
                                        rows="3"
                                        required>@if(isset($tiaRiskDetails['description_of_data_transfer'])){{$tiaRiskDetails['description_of_data_transfer']}}@endif</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>


                                <div class="col-md">
                                    <div class="form-label required">{{ __('Recipient Organization') }}</div>
                                    <textarea class="form-control" name="recipient_organization"
                                        @if(isset($tiaRiskDetails['recipient_organization'])) disabled @endif
                                        placeholder="Name of the organization receiving the data." rows="3"
                                        required>@if(isset($tiaRiskDetails['recipient_organization'])){{$tiaRiskDetails['recipient_organization']}}@endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Categories Shared') }}</div>
                                    <textarea class="form-control" name="data_categories_shared"
                                        @if(isset($tiaRiskDetails['data_categories_shared'])) disabled @endif
                                        placeholder="Specific categories of personal data being shared (e.g., name, address, contact information)."
                                        rows="3"
                                        required>@if(isset($tiaRiskDetails['data_categories_shared'])){{$tiaRiskDetails['data_categories_shared']}}@endif</textarea>
                                    <!--  minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Purpose of Sharing') }}</div>
                                    <textarea class="form-control" name="purpose_of_sharing"
                                        @if(isset($tiaRiskDetails['purpose_of_sharing'])) disabled @endif
                                        placeholder="Explain the legitimate reason for sharing the data." rows="3"
                                        required>@if(isset($tiaRiskDetails['purpose_of_sharing'])){{$tiaRiskDetails['purpose_of_sharing']}}@endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Notification Procedures') }}</div>
                                    <textarea class="form-control" name="notification_procedures"
                                        @if(isset($tiaRiskDetails['notification_procedures'])) disabled @endif
                                        placeholder="Describe the methods used to notify individuals whose data is being shared (e.g., privacy policy, contractual clauses)."
                                        rows="3"
                                        required>@if(isset($tiaRiskDetails['notification_procedures'])){{$tiaRiskDetails['notification_procedures']}}@endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Destruction Request Procedures') }}</div>
                                    <textarea class="form-control" name="destruction_request_procedures"
                                        @if(isset($tiaRiskDetails['destruction_request_procedures'])) disabled @endif
                                        placeholder="Outline the process for requesting the receiving organization to destroy the data when it's no longer required (e.g., defined timeframe in the agreement)."
                                        rows="3"
                                        required>@if(isset($tiaRiskDetails['destruction_request_procedures'])){{$tiaRiskDetails['destruction_request_procedures']}}@endif</textarea>
                                    <!-- minlength="30" <small class="text-muted">Minimum 30 characters required.</small> -->
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Notes') }}</div>
                                    <textarea class="form-control" name="notes" minlength="30"
                                        @if(isset($tiaRiskDetails['notes'])) disabled @endif
                                        placeholder="Include any additional considerations or specific details about the transfer."
                                        rows="3"
                                        required>@if(isset($tiaRiskDetails['notes'])){{$tiaRiskDetails['notes']}}@endif</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                            @php
                            if(!empty($tiaRiskDetails['id'])){
                            $privacy_officer_id = ($tiaRiskDetails['privacy_officer']);
                            $loginId = auth()->id();
                            }

                            @endphp
                            @if(!empty($loginId))
                            @if($loginId == $privacy_officer_id)
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Additional Comments/assumptions') }}</div>
                                    <textarea name="additional_comment" class="form-control" minlength="30"
                                        placeholder="Enter details..."
                                        {{ !empty($tiaRiskDetails['additional_comment']) ? 'disabled' : '' }}>{{(!empty($tiaRiskDetails['additional_comment']))?$tiaRiskDetails['additional_comment']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Date of approval') }}</div>
                                    <input name="date_approval" max="9999-12-31" min="{{ date('Y-m-d') }}"
                                        onclick="this.showPicker()" type="date" class="form-control"
                                        value="{{(!empty($tiaRiskDetails['date_approval']))?$tiaRiskDetails['date_approval']: '' }}"
                                        {{ !empty($tiaRiskDetails['date_approval']) ? 'disabled' : '' }}>

                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="status" class="form-control">
                                        <option value="">Please select</option>
                                        <option value="under_progress"
                                            {{ isset($tiaRiskDetails['status']) && $tiaRiskDetails['status'] == 'under_progress' ? 'selected' : '' }}>
                                            Under Progress</option>
                                        <option value="rejected"
                                            {{ isset($tiaRiskDetails['status']) && $tiaRiskDetails['status'] == 'rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                        <option value="Approve"
                                            {{ isset($tiaRiskDetails['status']) && $tiaRiskDetails['status'] == 'approve' ? 'selected' : '' }}>
                                            Approve</option>
                                    </select>
                                </div>
                            </div>

                            @endif
                            @endif


                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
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