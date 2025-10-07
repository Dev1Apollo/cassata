@extends('user.layouts.layout')
@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++)
                            <option value="{{$y}}" @if(isset($year) && $year==$y) {{ 'selected' }} @endif>{{$y}}</option>
                            @endfor
                    </select> -->

                </div>
            </div>

            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="javascript: history.go(-1)" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<ul class="steps steps-cyan steps-counter my-4">
    <li class="step-item {{ !empty($tpra) && ($tpra['is_Screening_Done'] == 0 && $tpra['is_diligence_done'] == 0 && $tpra['status'] != 'Approved') ? 'active' : '' }}">Screening</li>
    <li class="step-item {{ !empty($tpra) && ($tpra['is_Screening_Done'] == 1 && $tpra['is_diligence_done'] == 0 && $tpra['status'] != 'Approved') ? 'active' : '' }}">Diligence</li>
    <li class="step-item {{ !empty($tpra) && ($tpra['is_Screening_Done'] == 1 && $tpra['is_diligence_done'] == 1 && $tpra['status'] != 'Approved') ? 'active' : '' }}">Decision</li>
    <li class="step-item {{ !empty($tpra) && ($tpra['is_Screening_Done'] == 1 && $tpra['is_diligence_done'] == 1 && $tpra['status'] == 'Approved') ? 'active' : '' }}">Monitoring</li>

</ul>
@foreach($BIAdata as $dataNew)

<div class="page-body">
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <div id="table-default" class="table-responsive">

                    <table class="table table-stripped table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('BIA ID') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Department') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Impact Criteria') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Risk Level') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Stakeholder(s)') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Mitigation Strategy') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Comments') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Status') }}</th>
                                <th style="background-color: #B784A7; color: white;text-align: left !important;">{{ __('Compliance') }}</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody">
                            <tr>

                                <td>{{ $dataNew['bia']['change_bia_id'] ?? "" }}</td>
                                <td>{{ $dataNew['bia']['departments']['name'] }}</td>
                                <td>{{ "Health & Safety : " . $dataNew['bia']['health_risk_level'] ?? "" }} <br />
                                    {{ "Environmental : "  .$dataNew['bia']['environmental_risk_level'] ?? "" }} <br />
                                    {{ "Financial : " . $dataNew['bia']['financial_risk_level'] ?? "" }} <br />
                                    {{ "Operational : " . $dataNew['bia']['operational_risk_level'] ?? "" }} <br />
                                    {{ "Regulatory : " . $dataNew['bia']['regulatory_risk_level'] ?? "" }} <br />
                                    {{ "Reputational : " .$dataNew['bia']['reputational_risk_level'] ?? "" }}
                                </td>
                                <td>
                                    <?php
                                    $risk_level  = $dataNew['bia']['risk_level'];
                                    $color = "";
                                    $bgColor = "";
                                    if ($risk_level === 'HIGH') {
                                        $bgColor = '#FF0000'; // red
                                        $color = '#FFFFFF'; // white text
                                    } else if ($risk_level === 'MEDIUM') {
                                        $bgColor = '#FFC000'; // orange
                                        $color = '#FFFFFF'; // black text
                                    } else if ($risk_level === 'LOW') {
                                        $bgColor = '#008000'; // green
                                        $color = '#FFFFFF'; // white text
                                    } ?>
                                    <span style="font-weight:bold; color:{{ $color }}; background-color:{{ $bgColor }}; padding:4px 8px; border-radius:4px;font-size: 10px !important;">{{ $dataNew['bia']['risk_level'] ?? "" }}</span>
                                </td>
                                <td>
                                    @if(!empty($dataNew['bia']['notified_stakeholders']))
                                    @foreach($dataNew['bia']['notified_stakeholders'] as $user)
                                    <span class="badge bg-purple-lt">{{ __($user['name']) }}</a></span>
                                    @endforeach
                                    @else
                                    {{ __('-') }}
                                    @endif
                                </td>
                                <td style="white-space: pre-wrap; word-wrap: break-word;">{{ $dataNew['bia']['changeRequestRisks']['mitigation_plan'] ?? "" }}</td>
                                <td style="white-space: pre-wrap; word-wrap: break-word;">{{ $dataNew['bia']['changeRequestRisks']['comment'] ?? "" }}</td>
                                <td>{{ $dataNew['bia']['changeRequestRisks']['status'] ?? "" }}</td>
                                <td>{{ isset($dataNew['bia']['changeRequestRisks']['compliance']) && $dataNew['bia']['changeRequestRisks']['compliance'] == 1  ? "Yes" : "No" }}</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Task Assignment') }}
                </h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <th>{{ __('Task ID') }}</th>
                                <th class="text-center">{{ __('Description') }}</th>
                                <th class="text-center">{{ __('Owner') }}</th>
                                <th class="text-center">{{ __('Due Date') }}</th>
                                <th class="text-center">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        @foreach($dataNew['bia']['task_assignments'] as $task_assignments)
                        <tbody class="table-tbody">
                            <td>{{ $task_assignments['task_id'] ?? "" }}</td>
                            <td>{{ $task_assignments['description'] ?? "" }}</td>
                            <td>{{ $task_assignments['owner'] ?? "" }}</td>
                            <td>{{ isset($task_assignments['due_date']) && $task_assignments['due_date'] != "" ? date('d-m-Y', strtotime($task_assignments['due_date'])) : "" }}</td>
                            <td>{{ $task_assignments['status'] ?? "" }}</td>
                        </tbody>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Show Vendor TPRA Questionnaire
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">


        <div class="card">
            <div class="row g-0">
                <div class="col-12 col-md-12 d-flex flex-column">
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($data as $key => $question)

                            <div class="col-md-12">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ ($key+1) . ")" }} {{ $question['questions'] }}</div>
                                <small class="text-muted">({{ $question['qid'] }})</small>
                            </div>
                            <div class="col-md-4">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Answer') }}</div>
                                <input type="text" value="{{ $question['answers']['answer'] ?? '' }}" id="file" name="file[{{ $question['id'] }}]" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "readonly" }} @endif>
                            </div>
                            <!-- @if(isset($question['evidence_required']) && $question['evidence_required'] == 'Yes')
                            <div class="col-md-4">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Document') }}</div>
                                <select name="document_id[{{ $question['id'] }}]" id="document_id" type="text" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif>
                                        <option value="">{{ __('Select Document') }}</option>
                                        @foreach($documents as $document)
                                        <option value="{{ $document['id'] }}" @if(isset($question['answers']['document_id']) && $question['answers']['document_id']==$document['id']) {{ 'selected' }}@endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                <input type="file" id="file" name="file[{{ $question['id'] }}]" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "readonly" }} @endif>
                            </div>
                            @endif -->
                            <div class="col-md-@if(isset($question['evidence_required']) && $question['evidence_required'] == 'Yes'){{ 4 }}@else{{ 8 }} @endif">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Justification') }}</div>
                                <textarea name="justification[]" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "readonly" }} @endif minlength="30" class="form-control" rows="3" placeholder="{{ __('Enter Remarks') }}">{{(isset($question['answers']['justification'])) ? $question['answers']['justification'] : '' }}</textarea>

                            </div>

                            <hr />
                            @endforeach
                        </div>


                    </div>


                </div>
            </div>
        </div>

    </div>
</div>
<!--  -->
@stop
@section('javascript')
@parent

@stop