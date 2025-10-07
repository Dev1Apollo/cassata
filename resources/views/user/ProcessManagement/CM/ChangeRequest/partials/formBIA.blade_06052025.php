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
                    <a href="{{ route("user.process_management.cm.bia_list",["id" => $id,"year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="ChangeRequestBIAForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf

            <input type="hidden" name="id" value="{{(!empty($data['id'])) ? $data['id'] : '' }}">
            <input type="hidden" name="change_request_id" value="{{(!empty($id)) ? $id : '' }}">
            <input type="hidden" name="year" value="{{ $year ?? date('Y') }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">

                            <div id="ObservationTable">
                                <div class="observation-row border rounded p-3 mb-3">
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-4">
                                            <div class="form-label required">{{ __('Department') }}</div>
                                            <select name="department[]" class="form-control" required>
                                                <option value="">Department</option>
                                                @foreach($departments as $department)
                                                <option value="{{$department['id']}}">{{$department['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-1">
                                        <h3 style="text-align: center;">{{ __('Impact Criteria') }}</h3>
                                        <div class="col-md-11">
                                            <div class="row">
                                                <div class="col-md">
                                                    <div class="form-label required">{{ __('Health & Safety') }}</div>
                                                    <select name="health_risk_level[]" class="form-control risk-level" required>
                                                        <option value="">Select Impact</option>
                                                        @foreach(ratingsMaster('impact_rating') as $rating)
                                                        <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">{{ __('Environmental') }}</div>
                                                    <select name="environmental_risk_level[]" class="form-control risk-level" required>
                                                        <option value="">Select Impact</option>
                                                        @foreach(ratingsMaster('impact_rating') as $rating)
                                                        <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">{{ __('Financial') }}</div>
                                                    <select name="financial_risk_level[]" class="form-control risk-level" required>
                                                        <option value="">Select Impact</option>
                                                        @foreach(ratingsMaster('impact_rating') as $rating)
                                                        <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">{{ __('Operational') }}</div>
                                                    <select name="operational_risk_level[]" class="form-control risk-level" required>
                                                        <option value="">Select Impact</option>
                                                        @foreach(ratingsMaster('impact_rating') as $rating)
                                                        <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">{{ __('Regulatory') }}</div>
                                                    <select name="regulatory_risk_level[]" class="form-control risk-level" required>
                                                        <option value="">Select Impact</option>
                                                        @foreach(ratingsMaster('impact_rating') as $rating)
                                                        <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">{{ __('Reputational') }}</div>
                                                    <select name="reputational_risk_level[]" class="form-control risk-level" required>
                                                        <option value="">Select Impact</option>
                                                        @foreach(ratingsMaster('impact_rating') as $rating)
                                                        <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-label required">{{ __('Risk Level') }}</div>
                                            <div class="risk-output" style="font-size:10px; font-weight:bold;">-</div>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Stakeholder(s)') }}</div>
                                            <select class="form-control select2" required name="stakeholders_to_be_notified[]" multiple="">
                                                @foreach($users as $user)
                                                <option value="{{$user['id']}}" @if(!empty($notified_stakeholders) && in_array($user['id'],$notified_stakeholders)) selected @endif>{{$user['name']}}</option>
                                                @endforeach
                                            </select>
                                            <!-- <br><br> -->
                                            <!-- <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                            <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span> -->
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Mitigation Strategy') }}</div>
                                            <textarea name="mitigation_plan[]" class="form-control" placeholder="Enter Mitigation Plan"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Comments') }}</div>
                                            <textarea name="comments[]" class="form-control" placeholder="Enter Mitigation Plan"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Status') }}</div>
                                            <select name="current_status[]" id="current_status" class="form-control" required @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                                <option value="">{{ __('Select Status') }}</option>
                                                <option value="Approve" @if(isset($data['impact_class']) && $data['impact_class']=="Approve" ) {{ 'selected' }} @endif>{{ __('Approve') }}</option>
                                                <option value="Reject" @if(isset($data['impact_class']) && $data['impact_class']=="Reject" ) {{ 'selected' }} @endif>{{ __('Reject') }}</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Impacting Compliance') }}</div>
                                            @php $compliance = ""; @endphp
                                            @if(isset($data['compliance']))
                                            @if($data['compliance'] ==1)
                                            @php $compliance = "checked"; @endphp
                                            @endif
                                            @endif
                                            <label class="form-check form-switch form-switch-lg">
                                                <input name="compliance[]" class="form-check-input" type="checkbox" {{$compliance}}>
                                                <span class="form-check-label form-check-label-on">{{ __('Yes') }}</span>
                                                <span class="form-check-label form-check-label-off">{{ __('No') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary" id="addNewAuditControl">Add More</button>
                            </div>


                        </div>
                        @if(isset($data['is_final']) && $data['is_final'] == 1)
                        @else
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    BASELINE
                                </button> -->
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>