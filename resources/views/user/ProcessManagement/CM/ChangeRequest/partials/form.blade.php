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
                    <a href="{{ route("user.process_management.cm.changeRequestIndex") }}"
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
        <form id="ChangeRequestForm" method="POST" action="javascript:;" autocomplete="off"
            enctype="multipart/form-data">@csrf

            <input type="hidden" name="id" value="{{(!empty($data['id'])) ? $data['id'] : '' }}">
            <input type="hidden" name="year" value="{{ $year ?? date('Y') }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="form-label">{{ __('Change ID') }}</div>
                                    <input name="change_request_ID" type="text" class="form-control" readonly disabled
                                        placeholder="{{ __('Enter Change Request ID') }}"
                                        value="{{(!empty($ReferenceId)) ? $ReferenceId : '' }}">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">{{ __('Change Requester') }}</div>
                                    <select name="change_requester" id="change_requester" class="form-control" readonly
                                        disabled>
                                        <option value="">{{ __('Select Change Requester') }}</option>
                                        @foreach ($users as $user)
                                        <option value="{{ $user['id'] }}" @if(isset(auth()->user()->id) && $user['id']
                                            == auth()->user()->id) {{ 'selected' }} @endif>{{ $user['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Change Title') }}</div>
                                    <input name="change_title" required @if(isset($data['is_final']) &&
                                        $data['is_final']==1) readonly disabled @endif type="text" class="form-control"
                                        placeholder="{{ __('Enter Change Title') }}"
                                        value="{{(!empty($data['change_title'])) ? $data['change_title'] : '' }}">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">{{ __('Date') }}</div>
                                    <input type="date" name="date" onclick="this.showPicker()"
                                        min="{{ date('Y-m-d', strtotime('-3 days')) }}" @if(isset($data['is_final']) &&
                                        $data['is_final']==1) readonly disabled @endif class="form-control"
                                        placeholder="{{ __('Enter Date') }}"
                                        value="{{(!empty($data['date'])) ? $data['date'] : date('Y-m-d') }}">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Description of the proposed change.') }}
                                    </div>
                                    <textarea name="description" minlength="30" required @if(isset($data['is_final']) &&
                                        $data['is_final']==1) readonly disabled @endif class="form-control" rows="3"
                                        placeholder="{{ __('Enter Description') }}">{{(!empty($data['description'])) ? $data['description'] : '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Change Priority') }}</div>
                                    <select name="priority" id="priority" class="form-select" required
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">{{ __('Select Priority') }}</option>
                                        <option style="background-color:#FF0000" data-color="#FF0000" value="Critical"
                                            @if(isset($data['priority']) && $data['priority']=="Critical" )
                                            {{ 'selected' }} @endif>{{ __('Critical') }}</option>
                                        <option style="background-color:#ED7D31" data-color="#ED7D31" value="High"
                                            @if(isset($data['priority']) && $data['priority']=="High" ) {{ 'selected' }}
                                            @endif>{{ __('High') }}</option>
                                        <option style="background-color:#FFC000" data-color="#FFC000" value="Medium"
                                            @if(isset($data['priority']) && $data['priority']=="Medium" )
                                            {{ 'selected' }} @endif>{{ __('Medium') }}</option>
                                        <option style="background-color:#008000" data-color="#008000" value="Low"
                                            @if(isset($data['priority']) && $data['priority']=="Low" ) {{ 'selected' }}
                                            @endif>{{ __('Low') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Change Category') }}</div>
                                    <select name="change_category" id="change_category" class="form-select" required
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">{{ __('Select Change Category') }}</option>
                                        <option value="Permanent" @if(isset($data['change_category']) &&
                                            $data['change_category']=="Permanent" ) {{ 'selected' }} @endif>
                                            {{ __('Permanent') }}</option>
                                        <option value="Project Based" @if(isset($data['change_category']) &&
                                            $data['change_category']=="Project Based" ) {{ 'selected' }} @endif>
                                            {{ __('Project Based') }}</option>
                                        <option value="Testing" @if(isset($data['change_category']) &&
                                            $data['change_category']=="Testing" ) {{ 'selected' }} @endif>
                                            {{ __('Testing') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Source') }}</div>
                                    <select name="source" id="source" class="form-select" required
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">{{ __('Select Source') }}</option>
                                        <option value="Internal" @if(isset($data['source']) &&
                                            $data['source']=="Internal" ) {{ 'selected' }} @endif>{{ __('Internal') }}
                                        </option>
                                        <option value="External" @if(isset($data['source']) &&
                                            $data['source']=="External" ) {{ 'selected' }} @endif>{{ __('External') }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Impacted Department') }}</div>
                                    <select name="impacted_department[]" id="impacted_department"
                                        class="form-select select2" required @if(isset($data['is_final']) &&
                                        $data['is_final']==1) readonly disabled @endif multiple="">
                                        <option value="">{{ __('Select Users Impacted') }}</option>
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}" @if(!empty($change_impacted_department) &&
                                            in_array($department['id'],$change_impacted_department)) selected @endif>
                                            {{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Change Type') }}</div>
                                    <select name="change_type" id="change_type" class="form-select" required
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">{{ __('Select Change Type') }}</option>
                                        <option style="background-color:#4299e1" data-color="#4299e1" value="Normal"
                                            @if(isset($data['change_type']) && $data['change_type']=="Normal" )
                                            {{ 'selected' }} @endif>{{ __('Normal') }}</option>
                                        <option style="background-color:#FFC000" data-color="#FFC000" value="Emergency"
                                            @if(isset($data['change_type']) && $data['change_type']=="Emergency" )
                                            {{ 'selected' }} @endif>{{ __('Emergency') }}</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Rational') }}</div>
                                    <select name="rational" id="rational" class="form-select" required
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">{{ __('Select Rational') }}</option>
                                        <option value="Perfromance Improvment" @if(isset($data['rational']) &&
                                            $data['rational']=="Perfromance Improvment" ) {{ 'selected' }} @endif>
                                            {{ __('Perfromance Improvment') }}</option>
                                        <option value="Regulatory Mandate" @if(isset($data['rational']) &&
                                            $data['rational']=="Regulatory Mandate" ) {{ 'selected' }} @endif>
                                            {{ __('Regulatory Mandate') }}</option>
                                        <option value="Enhanacement" @if(isset($data['rational']) &&
                                            $data['rational']=="Enhanacement" ) {{ 'selected' }} @endif>
                                            {{ __('Enhanacement') }}</option>
                                        <option value="Cost Optimization" @if(isset($data['rational']) &&
                                            $data['rational']=="Cost Optimization" ) {{ 'selected' }} @endif>
                                            {{ __('Cost Optimization') }}</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Select Document') }}</div>
                                    <select name="document_id[]" required class="select2 w-100" multiple
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">Please Select</option>
                                        @foreach($documents as $document)
                                        <option value="{{ $document['id'] }}" @if(!empty($atteched_documents) &&
                                            in_array($document['id'],$atteched_documents)) selected="" @endif>
                                            {{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Approver / Reviewer') }}</div>
                                    <select class="form-select" required name="approver" id="approver"
                                        @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                        <option value="">{{ __('Select Approver / Reviewer') }}</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(!empty($data['approver']) &&
                                            $data['approver']==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if(isset($data['is_final']) && $data['is_final'] == 1)
                        @else
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <button type="submit" name="button_action" id="baselineButton" value="Baseline"
                                    class="btn btn-success">
                                    Submit
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>