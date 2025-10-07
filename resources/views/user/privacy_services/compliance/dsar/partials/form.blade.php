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
                    <a href="{{ route("user.privacy_services.compliance.dsar.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="DsarForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <?php $record_id = "";
                                ?>
                                @if(isset($ReferenceId))
                                <?php
                                $ReferenceId = $ReferenceId; ?>
                                @else
                                <?php
                                $ReferenceId = $dsar['reference_no'] ?? "";
                                ?>
                                @endif
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Reference No') }}</div>
                                    <input type="text" disabled readonly class="form-control" value="{{$ReferenceId}}">
                                    <input type="hidden" name="record_id" class="refNo" value="{{$ReferenceId}}">
                                    <input type="hidden" name="year" class="year" value="{{$year}}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Date Received') }}</div>
                                    <input name="date_received" max="9999-12-31" onclick="this.showPicker()" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} @endif type="date" class="form-control" placeholder="{{ __('Enter Department Name') }}" value="{{(!empty($dsar['date_received']))?$dsar['date_received']: date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <select class="form-control select2" name="department_id" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} {{ 'disabled' }} @endif required>
                                        <option value="">Select</option>
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}" @if(isset($dsar['department_id']) && $dsar['department_id']==$department['id']) selected @endif>{{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Assigned To') }}</div>
                                    <select name="assigned_to" class="select2" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} {{ 'disabled' }} @endif required>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        @if(auth()->user()->id != $user['id'])
                                        <option value="{{$user['id']}}" @if(isset($dsar['assigned_to']) && $dsar['assigned_to']==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Request Type') }}</div>
                                    <select class="form-control selectBox" name="request_type" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} {{ 'disabled' }} @endif required>
                                        <option value="">Select</option>
                                        @foreach(masters('dsar_request_type') as $requestType)
                                        <option value="{{$requestType['value']}}" @if(isset($dsar['request_type']) && $dsar['request_type']==$requestType['value']) selected @endif>{{$requestType['value']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select class="form-control selectBox" name="status" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} {{ 'disabled' }} @endif required>
                                        <option value="">Select</option>
                                        @foreach(masters('dsar_status') as $status)
                                        <option value="{{$status['value']}}" @if(isset($dsar['status']) && $dsar['status']==$status['value']) selected @endif>{{$status['value']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Response Sent') }}</div>
                                    <select class="form-control selectBox" name="response_sent" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} {{ 'disabled' }} @endif required>
                                        <option value="">Select</option>
                                        @foreach(masters('dsar_response_sent') as $sent)
                                        <option value="{{$sent['value']}}" @if(isset($dsar['response_sent']) && $dsar['response_sent']==$sent['value']) selected @endif>{{$sent['value']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Subject') }}</div>
                                    <textarea name="data_subject" minlength="30" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} @endif class="form-control" placeholder="Enter details...">{{(!empty($dsar['data_subject']))?$dsar['data_subject']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Additional Notes') }}</div>
                                    <textarea name="additional_notes" minlength="30" @if(isset($dsar['is_final']) && $dsar['is_final']==1) {{ "readonly" }} @endif class="form-control" placeholder="Enter details...">{{(!empty($dsar['additional_notes']))?$dsar['additional_notes']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('GRC/DPO Notes') }}</div>
                                    <textarea name="grc_dpo_notes" minlength="30" class="form-control" placeholder="Enter details...">{{(!empty($dsar['grc_dpo_notes']))?$dsar['grc_dpo_notes']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                @if(!empty($dsar) && (isset($dsar['is_final']) && $dsar['is_final'] == 1))
                                @else
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    Submit
                                </button> -->
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>