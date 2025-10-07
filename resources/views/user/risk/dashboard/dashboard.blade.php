@extends('user.layouts.layout')
@section('content')
<style>
.user-management-dashboard {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.dashboard-title {
    color: #3A3845;
    margin-bottom: 1.5rem;
    font-weight: 600;
    border-left: 4px solid #774360;
    padding-left: 12px;
}

.summary-cards {
    margin-bottom: 2rem;
}

.summary-card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    /* height: 100%; */
    margin-bottom: 1rem;
}

.summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
}

.card-red {
    background-color: #B73E3E;
    color: white;
}

.card-purple {
    background-color: #774360;
    color: white;
}

.card-blue {
    background-color: #4C5270;
    color: white;
}

.card-orange {
    background-color: #DD5353;
    color: white;
}

.card-peach {
    background-color: #bd5506;
    /* Peach color */
    color: white;
}

/* .card-purple {
    background-color: #d7c4df;
    
color: white;
}

*/
.card-cyan {
    background-color: #00CED1;
    /* Cyan color */
    color: white;
}

.card-lightorange {
    background-color: #ff5100;
    /* Light Salmon color */
    color: white;
}

/* Your existing red style */
/* .card-red {
    background-color: #B73E3E;
    color: white;
} */

.card-content {
    display: flex;
    align-items: center;
    /* padding: 1.5rem; */
}

.card-icon {
    margin-right: 1.5rem;
}

.card-icon svg {
    stroke: white;
}

.card-text {
    flex: 1;
}

.card-title {
    font-size: 1rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
    text-align: end;
}

.card-value {
    font-size: 1.75rem;
    font-weight: 600;
    text-align: end;
}

.data-visualization {
    margin-top: 1rem;
}

.data-table,
.chart-card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    height: 100%;
}

.card-header {
    background-color: #4C5270;
    color: white;
    border-radius: 10px 10px 0 0 !important;
    /* padding: 1rem 1.5rem; */
    padding: 10px 10px;
}

.card-header h5 {
    margin: 0;
    font-weight: 500;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th {
    background-color: #774360;
    color: white;
    font-weight: 500;
    padding: 1rem;
}

.table td {
    padding: 1rem;
    border-bottom: 1px solid #f0f0f0;
}

.table tr:last-child td {
    border-bottom: none;
}

.chart-container {
    height: 300px;
    padding: 1rem;
}

.card {
    height: 80%;
}

.apexcharts-pie-series path {
    transition: all 0.3s ease-in-out;
}

.apexcharts-pie-series path:hover {
    filter: brightness(1.1);
    transform: scale(1.05);
}

.chart-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    height: 350px;
}

#user-department-chart {
    flex: 1 1 100%;
    max-width: 100%;
}

#user-department-chart svg {
    position: absolute;
    top: -50px;
}

.apexcharts-legend {
    flex: 1 1 70%;
    max-width: 70%;
}

@media (max-width: 768px) {
    .card-content {
        flex-direction: column;
        text-align: center;
    }

    .card-icon {
        margin-right: 0;
        margin-bottom: 1rem;
    }
}
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <!-- Page pre-title -->
                <!-- <div class="page-pretitle">
                    Overview
                </div> -->
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/risk/dashboard')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if(isset($year) && $year==$y)
                                selected @endif>{{$y}}</option>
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
        @if(isset($risk_summary['risk_summary']))

        <div class="row row-cards mt-4">
            @if(isset($risk_summary['risk_summary']['actions_summary']))
            <div class="col-lg-4">
                <h4 class="dashboard-title">Risk Categories</h4>
                <div class="card-body">
                    <div id="risk-category-semi-donut-chart" style="height: 250px;"></div>
                </div>
            </div>
            @endif
            @if(isset($risk_summary['risk_summary']['actions_summary']))
            <div class="col-lg-4">
                <h4 class="dashboard-title">Action Required</h4>
                <div class="card-body">
                    <div id="action-required-pyramid-chart" style="height: 520px;"></div>
                </div>
            </div>
            @endif
            @if(isset($risk_summary['risk_summary']['risk_ratings_summary']))
            <div class="col-lg-4">

                <h4 class="dashboard-title">Risk Ratings</h4>

                <div class="card-body">
                    <div id="risk-rating-bar-chart" style="height: 520px;"></div>
                </div>
            </div>
            @endif
        </div>

        <div class="row row-cards mt-4">
            @if(isset($risk_summary['risk_summary']['status_summary']))
            <div class="col-lg-6">
                <h4 class="dashboard-title">Risk Status</h4>
                <div class="card-body">
                    <div id="risk-status-Semi Donut-chart" style="height: 250px;"></div>
                </div>
            </div>
            @endif
            @if(isset($risk_summary['risk_summary']['users_summary']))
            <div class="col-lg-6">
                <h4 class="dashboard-title">Risk by User</h4>
                <div class="card-body">
                    <div id="Risk-user-pyramid-chart" style="height: 300px;"></div>
                </div>
            </div>
            @endif
        </div>
        @endif

    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.risk.dashboard.partials.dashboard_scripts')
@stop