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
                    <a href="{{ route('user.indian_compliance.technical.findingList', $finding['vapt_id'] ?? $id ?? '') }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                    <form action="{{url('/user/indian-compliance/technical/finding/show/'.$finding['id'] ?? $id ?? '')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page body -->

<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div id="table-default" style="  overflow-x: auto;">
                        <h3>Finding</h3>
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead class="text-center">
                                <tr>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Finding ID') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Asset Class') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Reported Date') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Status') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Stage') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="table-tbody text-center">
                                <tr>
                                    <td>
                                        {{ $finding['finding_ID'] }}
                                    </td>
                                    <td>
                                        {{ $finding['asset_class'] }}
                                    </td>
                                    <td>
                                        {{ date('d-m-Y',strtotime($finding['reported_date'])) }}
                                    </td>
                                    <td>
                                        {{ $finding['Status'] }}
                                    </td>
                                    <td>
                                        {{ $finding['Stage'] }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <hr />
                        <h3>Finding Details</h3>
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead class="text-center">
                                <tr>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('IP Address') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Hostname') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Assessment Date') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Vulnerability ID') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Vulnerability Name') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Description') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Severity Level') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Risk Score') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Affected Components') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Exploitability') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Impact') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Tools Used') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Remediation Steps') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Status') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Comments') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="table-tbody text-center">
                                @foreach($finding['details'] as $details)
                                <tr>
                                    <td>
                                        {{ $details['ip_address'] }}
                                    </td>
                                    <td>
                                        {{ $details['hostname'] }}
                                    </td>
                                    <td>
                                        {{ date('d-m-Y',strtotime($details['assessment_date'])) }}
                                    </td>
                                    <td>
                                        {{ $details['vulnerability_id'] }}
                                    </td>
                                    <td>
                                        {{ $details['vulnerability_name'] }}
                                    </td>


                                    <td>
                                        {{ $details['description'] }}
                                    </td>
                                    <td>
                                        {{ $details['severity_level'] }}
                                    </td>
                                    <td>
                                        {{ $details['risk_score'] }}
                                    </td>
                                    <td>
                                        {{ $details['affected_components'] }}
                                    </td>
                                    <td>
                                        {{ $details['exploitability'] }}
                                    </td>
                                    <td>
                                        {{ $details['impact'] }}
                                    </td>
                                    <td>
                                        {{ $details['tools_used'] }}
                                    </td>
                                    <td>
                                        {{ $details['remediation_steps'] }}
                                    </td>
                                    <td>
                                        {{ $details['status'] }}
                                    </td>
                                    <td>
                                        {{ $details['comments'] }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <hr />
                        @if(!empty($vaptAssetClassWise))
                        <h3>Asset Class Impact</h3>
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead class="text-center">
                                <tr>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Assessment Id') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Asset Class') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Vulnerabilities') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Impact Level') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Probability') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Risk Level') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Status') }}
                                    </th>
                                    <th style="background-color: #B784A7; color: white;">
                                        {{ __('Description') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="table-tbody text-center">
                                @foreach($vaptAssetClassWise as $classWise)
                                <tr>
                                    <td>
                                        {{ $classWise['assessment_id'] }}
                                    </td>
                                    <td>
                                        {{ $classWise['asset_class'] }}
                                    </td>
                                    <td>
                                        <?php $vulnerabilities = implode(" | ", array_column($classWise['impact'], 'vulnerabilities')); ?>
                                        {{ $vulnerabilities ?? "" }}
                                    </td>
                                    <td>
                                        <?php $impactLevels = implode(" | ", array_column($classWise['impact'], 'impact_level')); ?>
                                        {{ $impactLevels ?? '' }}
                                    </td>
                                    <td>
                                        <?php $probability = implode(" | ", array_column($classWise['impact'], 'probability')); ?>
                                        {{ $probability ?? '' }}
                                    </td>
                                    <td>
                                        <?php $risk_level = implode(" | ", array_column($classWise['impact'], 'risk_level')); ?>
                                        {{ $risk_level ?? ''}}
                                    </td>
                                    <td>
                                        {{ $classWise['status'] }}
                                    </td>
                                    <td>
                                        <?php $description = implode(" | ", array_column($classWise['impact'], 'description')); ?>
                                        {{ $description ?? '' }}
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>

                            <?php
                            // Extract risk scores
                            $riskScores = array_column($classWise['impact'], 'risk_score');

                            // Calculate average risk score
                            $averageRiskScore = count($riskScores) > 0 ? array_sum($riskScores) / count($riskScores) : 0;
                            ?>
                        </table>
                        @endif
                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <div class="form-label">{{ __('Business Impact Analysis (BIA) ?') }}</div>
                                <select class="form-select" name="isBIA" id="isBIA">
                                    <option value="">Select</option>
                                    <option value="Yes" {{ isset($vaptBia['id']) && $vaptBia['id'] > 0 ? 'selected' : '' }}>Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <hr />
                        </div>

                        <div id="div_bia" style="display: none;">
                            @include('user.IndianCompliance.vapt.technical.biaCreate')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.IndianCompliance.vapt.technical.partials.findingShowScripts')
@stop