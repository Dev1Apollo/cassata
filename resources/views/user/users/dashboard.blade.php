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
                    <form action="{{url('/user/users/dashboard')}}" method="get">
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
        @if(isset($users_summary['counts_summary']) && !empty($users_summary))

        <div class="row">
            @foreach($users_summary['counts_summary'] as $countSummary)
            <div class="col-sm-6 col-lg-3">
                <a href="@if($countSummary['title'] == 'Total Users' || $countSummary['title'] == 'Active Users' || $countSummary['title'] == 'Inactive Users' || $countSummary['title'] == 'Department') javascript:void(0) @else # @endif"
                    onclick="@if($countSummary['title'] == 'Total Users' || $countSummary['title'] == 'Active Users' || $countSummary['title'] == 'Inactive Users' || $countSummary['title'] == 'Department')openUserListPopup('{{ $countSummary['title'] }}', '{{ $year }}') @endif"
                    class="card-link">
                    <div class="card summary-card 
                                @if($countSummary['title'] == 'Total Users') card-red
                                @elseif($countSummary['title'] == 'Active Users') card-purple
                                @elseif($countSummary['title'] == 'Department') card-blue
                                @else card-orange @endif">
                        <div class="card-body">
                            <div class="card-content">
                                <div class="card-icon">
                                    @if($countSummary['title'] == "Total Users")
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                    </svg>
                                    @elseif($countSummary['title'] == "Active Users")
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                        <path d="M15 19l2 2l4 -4" />
                                    </svg>
                                    @elseif($countSummary['title'] == "Department")
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M3 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path
                                            d="M15 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path
                                            d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M6 15v-1a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v1" />
                                        <path d="M12 9l0 3" />
                                    </svg>
                                    @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.948 0 1.818 .33 2.504 .88" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        <path d="M16 19h6" />
                                    </svg>
                                    @endif
                                </div>
                                <div class="card-text">
                                    <div class="card-title">{{$countSummary['title']}}</div>
                                    <div class="card-value">{{$countSummary['value']}}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <br>

        <div class="row row-cards">
            <!-- <div class="col-lg-6">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-bordered">
                            <thead>
                                <tr>
                                    <th width="50%" class="text-center" style="background-color: #B784A7; color: white">Department</th>
                                    <th width="50%" class="text-center" style="background-color: #B784A7; color: white">No. of Roles</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users_summary['departments_summary']['dept_roles'] as $deptRole)
                                <tr>
                                    <td class="text-center"><strong>{{$deptRole['dept_name']}}</strong></td>
                                    <td class="text-center">
                                        {{$deptRole['total_roles']}}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> -->
            <div class="col-lg-12">
                <h4 class="dashboard-title">
                    {{ __('User Distribution by Department') }}
                </h4>
                <br />
                <br />
                <div id="user-department-chart"></div>

            </div>

        </div>
        @endif

    </div>
</div>

<!-- Dynamic Modal -->
<div class="modal modal-blur fade" id="dynamic-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dynamic-modal-title">Modal Title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="dynamic-modal-body">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.users.partials.dashboard_scripts')
@stop