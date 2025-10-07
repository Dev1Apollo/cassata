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
                    <a href="{{ route("user.tprm.bia_list",["id" => $id,"year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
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
            <input type="hidden" name="tpra_id" value="{{(!empty($id)) ? $id : '' }}">
            <input type="hidden" name="vendor_id" value="{{(!empty($tpras->vendor_id)) ? $tpras->vendor_id : '' }}">
            <input type="hidden" name="year" value="{{ $year ?? date('Y') }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            @if(!is_object($data ?? null))
                            <div id="ObservationTable">
                                <?php $iCounter = 0;
                                ?>
                                @foreach($departments as $department)
                                <div class="observation-form">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 10%;">ID</th>
                                                <th style="width: 20%;">Department</th>
                                                <th>Impact Criteria</th>
                                                <th>Risk Level</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="observation-row">
                                                <td>
                                                    <span class="reference-text">{{ $ReferenceId }}</span>
                                                    <input type="hidden" name="change_bia_id[]" class="form-control reference-input" value="{{ $ReferenceId }}" readonly>
                                                    <?php
                                                    $baseId = $ReferenceId;
                                                    $extract_number  = explode('_', $baseId);
                                                    $number = ltrim($extract_number[4], '0');
                                                    $number = $number + 1;
                                                    $ReferenceId = $extract_number[0] . "_" . $extract_number[1] . "_" . $extract_number[2] . "_" . $extract_number[3] . "_" . str_pad($number, 4, '0', STR_PAD_LEFT);
                                                    ?>
                                                </td>
                                                <td>
                                                    <input name="department[]" class="form-check-input" type="hidden" value="{{$department['id']}}">
                                                    <input class="form-control" type="text" readonly value="{{$department['name']}}">

                                                </td>
                                                <td>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td>
                                                                <div class="row g-3">
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Health & Safety') }}</div>
                                                                        <select name="health_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Financial') }}</div>
                                                                        <select name="financial_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Regulatory') }}</div>
                                                                        <select name="regulatory_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="row g-3 mt-1">
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Environmental') }}</div>
                                                                        <select name="environmental_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Operational') }}</div>
                                                                        <select name="operational_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Reputational') }}</div>
                                                                        <select name="reputational_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Stakeholder(s)') }}</div>
                                            <select class="form-select select2" required name="stakeholders_to_be_notified[{{ $iCounter }}][]" id="stakeholders_to_be_notified_{{ $iCounter }}" multiple="">
                                                @foreach($users as $user)
                                                <option value="{{$user['id']}}" @if(!empty($notified_stakeholders) && in_array($user['id'],$notified_stakeholders)) selected @endif>{{$user['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Mitigation Strategy') }}</div>
                                            <textarea name="mitigation_plan[]" minlength="30" class="form-control" placeholder="Enter Mitigation Strategy"></textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Comments') }}</div>
                                            <textarea name="comments[]" minlength="30" class="form-control" placeholder="Enter Comments"></textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Status') }}</div>
                                            <select name="current_status[]" id="current_status" class="form-select" required @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                                <option value="">{{ __('Select Status') }}</option>
                                                <option value="Approve" @if(isset($data['changeRequestRisks']['status']) && $data['changeRequestRisks']['status']=="Approve" ) {{ 'selected' }} @endif>{{ __('Approve') }}</option>
                                                <option value="Reject" @if(isset($data['changeRequestRisks']['status']) && $data['changeRequestRisks']['status']=="Reject" ) {{ 'selected' }} @endif>{{ __('Reject') }}</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Compliance') }}</div>
                                            @php $compliance = ""; @endphp
                                            @if(isset($data['changeRequestRisks']['compliance']))
                                            @if($data['changeRequestRisks']['compliance'] ==1)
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
                                <hr />
                                <?php $iCounter++; ?>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" id="addNewAuditControl">Add More</button>
                            @else
                            <div id="ObservationTable">
                                <?php $iCounter = 0;
                                ?>

                                <div class="observation-form">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 10%;">ID</th>
                                                <th style="width: 20%;">Department</th>
                                                <th>Impact Criteria</th>
                                                <th>Risk Level</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="observation-row">
                                                <td>
                                                    <span class="reference-text">{{ $ReferenceId }}</span>
                                                    <input type="hidden" name="change_bia_id[]" class="form-control reference-input" value="{{ $ReferenceId }}" readonly>
                                                </td>
                                                <td>

                                                    <input name="department[]" class="form-check-input" type="hidden" value="{{$data['department']}}">
                                                    @foreach($departments as $department)
                                                    @if($data['department'] == $department['id'])
                                                    <input class="form-control" type="text" readonly value="{{$department['name']}}">
                                                    @break
                                                    @endif
                                                    @endforeach

                                                </td>
                                                <td>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td>
                                                                <div class="row g-3">
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Health & Safety') }}</div>
                                                                        <select name="health_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if($data['health_risk_level']==$rating['value']) {{ 'selected' }} @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Financial') }}</div>
                                                                        <select name="financial_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if($data['financial_risk_level']==$rating['value']) {{ 'selected' }} @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Regulatory') }}</div>
                                                                        <select name="regulatory_risk_level[]" class="form-control risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if($data['regulatory_risk_level']==$rating['value']) {{ 'selected' }} @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="row g-3 mt-1">
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Environmental') }}</div>
                                                                        <select name="environmental_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if($data['environmental_risk_level']==$rating['value']) {{ 'selected' }} @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Operational') }}</div>
                                                                        <select name="operational_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if($data['operational_risk_level']==$rating['value']) {{ 'selected' }} @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md">
                                                                        <div class="form-label required">{{ __('Reputational') }}</div>
                                                                        <select name="reputational_risk_level[]" class="form-select risk-level" required>
                                                                            <option value="">Risk Level</option>
                                                                            @foreach(ratingsMaster('impact_rating') as $rating)
                                                                            <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if($data['reputational_risk_level']==$rating['value']) {{ 'selected' }} @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Stakeholder(s)') }}</div>
                                            <select class="form-control select2" required name="stakeholders_to_be_notified[0][]" id="stakeholders_to_be_notified_{{ $iCounter }}" multiple="">
                                                @foreach($users as $user)
                                                <option value="{{$user['id']}}" @if(!empty($notified_stakeholders) && in_array($user['id'],$notified_stakeholders)) selected @endif>{{$user['name']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="hidden" name="changeRequestRiskID" value="{{$data['changeRequestRisks']['id']}}">
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Mitigation Strategy') }}</div>
                                            <textarea name="mitigation_plan[]" minlength="30" class="form-control" placeholder="Enter Mitigation Strategy">{{ $data['changeRequestRisks']['mitigation_plan'] }}</textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Comments') }}</div>
                                            <textarea name="comments[]" minlength="30" class="form-control" placeholder="Enter Comments">{{ $data['changeRequestRisks']['comment'] }}</textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Status') }}</div>
                                            <select name="current_status[]" id="current_status" class="form-select" required @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                                <option value="">{{ __('Select Status') }}</option>
                                                <option value="Approve" @if(isset($data['changeRequestRisks']['status']) && $data['changeRequestRisks']['status']=="Approve" ) {{ 'selected' }} @endif>{{ __('Approve') }}</option>
                                                <option value="Reject" @if(isset($data['changeRequestRisks']['status']) && $data['changeRequestRisks']['status']=="Reject" ) {{ 'selected' }} @endif>{{ __('Reject') }}</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Compliance') }}</div>
                                            @php $compliance = ""; @endphp
                                            @if(isset($data['changeRequestRisks']['compliance']))
                                            @if($data['changeRequestRisks']['compliance'] ==1)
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
                            </div>
                            @endif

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