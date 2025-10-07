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

            @if(!empty($finding))
            <?php $url = route('user.indian_compliance.technical.findingList', $finding[0]['vapt_id']); ?>
            @else
            <?php $url = route('user.indian_compliance.technical.index'); ?>
            @endif
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ $url }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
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
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead>
                                <tr>
                                    <th style="background-color: #B784A7; color: white;">Finding ID</th>
                                    <th style="background-color: #B784A7; color: white;">Vulnerability Name</th>
                                    <th style="background-color: #B784A7; color: white;">Asset Affected</th>
                                    <th style="background-color: #B784A7; color: white;">Business Function Impacted</th>
                                    <th style="background-color: #B784A7; color: white;">Operational Impact</th>
                                    <th style="background-color: #B784A7; color: white;">Financial Impact ($)</th>
                                    <th style="background-color: #B784A7; color: white;">Reputational Impact</th>
                                    <th style="background-color: #B784A7; color: white;">Regulatory/Compliance Impact</th>
                                    <th style="background-color: #B784A7; color: white;">RTO (hrs)</th>
                                    <th style="background-color: #B784A7; color: white;">RPO (hrs)</th>
                                    <th style="background-color: #B784A7; color: white;">Risk Level</th>
                                    <th style="background-color: #B784A7; color: white;">Mitigation Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($finding as $report)
                                <?php
                                $vulnerability_name = "";
                                foreach ($report['details'] as $detail) {
                                    $vulnerability_name .= $detail['vulnerability_name'] . ",";
                                }
                                $vulnerability_name = rtrim($vulnerability_name, ",");
                                ?>

                                <tr>
                                    <td>{{ $report['finding_ID'] }}</td>
                                    <td>{{ $vulnerability_name }}</td>
                                    <!-- <td>{{ $report['asset_class'] }}</td> -->
                                    <td>{{ $report['vapt_biases'][0]['asset_affected'] ?? "" }}</td>
                                    <td>{{ $report['vapt_biases'][0]['business_function_impacted'] ?? '' }}</td>
                                    <td>{{ $report['vapt_biases'][0]['operational_impact'] ?? "" }}</td>
                                    <td>{{ $report['vapt_biases'][0]['financial_impact'] ?? '' }}</td>
                                    <td>{{ $report['vapt_biases'][0]['reputational_impact'] ?? "" }}</td>
                                    <td>{{ $report['vapt_biases'][0]['regulatory_compliance_impact'] ?? '' }}</td>
                                    <td>{{ $report['vapt_biases'][0]['recovery_time_objective'] ?? '' }}</td>
                                    <td>{{ $report['vapt_biases'][0]['recovery_point_objective'] ?? '' }}</td>
                                    <td>{{ $report['vapt_biases'][0]['risk_level'] ?? '' }}</td>
                                    <td>{{ $report['vapt_biases'][0]['mitigation_priority'] ?? '' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent

@stop