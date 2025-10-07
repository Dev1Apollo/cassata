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
                    <a href="{{ route("user.process_management.cm.bia_list",["id" => $cr_id,"year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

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

                                <td>{{ $BIAdata['change_bia_id'] ?? "" }}</td>
                                <td>{{ $BIAdata['departments']['name'] }}</td>
                                <td>{{ "Health & Safety : " . $BIAdata['health_risk_level'] ?? "" }} <br />
                                    {{ "Environmental : "  .$BIAdata['environmental_risk_level'] ?? "" }} <br />
                                    {{ "Financial : " . $BIAdata['financial_risk_level'] ?? "" }} <br />
                                    {{ "Operational : " . $BIAdata['operational_risk_level'] ?? "" }} <br />
                                    {{ "Regulatory : " . $BIAdata['regulatory_risk_level'] ?? "" }} <br />
                                    {{ "Reputational : " .$BIAdata['reputational_risk_level'] ?? "" }}
                                </td>
                                <td>
                                    <?php
                                    $risk_level  = $BIAdata['risk_level'];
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
                                    <span style="font-weight:bold; color:{{ $color }}; background-color:{{ $bgColor }}; padding:4px 8px; border-radius:4px;font-size: 10px !important;">{{ $BIAdata['risk_level'] ?? "" }}</span>
                                </td>
                                <td>
                                    @if(!empty($BIAdata['notified_stakeholders']))
                                    @foreach($BIAdata['notified_stakeholders'] as $user)
                                    <span class="badge bg-purple-lt">{{ __($user['name']) }}</a></span>
                                    @endforeach
                                    @else
                                    {{ __('-') }}
                                    @endif
                                </td>
                                <td style="white-space: pre-wrap; word-wrap: break-word;">{{ $BIAdata['changeRequestRisks']['mitigation_plan'] ?? "" }}</td>
                                <td style="white-space: pre-wrap; word-wrap: break-word;">{{ $BIAdata['changeRequestRisks']['comment'] ?? "" }}</td>
                                <td>{{ $BIAdata['changeRequestRisks']['status'] ?? "" }}</td>
                                <td>{{ isset($BIAdata['changeRequestRisks']['compliance']) && $BIAdata['changeRequestRisks']['compliance'] == 1  ? "Yes" : "No" }}</td>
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

@include('user.ProcessManagement.CM.ChangeRequest.task_list')

@stop
@section('javascript')
@parent

@stop