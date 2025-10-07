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
                    {{ __('Dashboard') }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/dashboard')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++) <!--<option value="{{$y}}" @if(isset($_GET['year']) &&
                                $_GET['year']==$y) selected @endif>{{$y}}</option>-->
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Body with Modern Layout -->
<div class="page-body">
    <div class="container-fluid">
        <!-- User Management Section -->
        @if(isset($users_summary['counts_summary']) && !empty($users_summary))
        <div class="user-management-dashboard">
            <h3 class="dashboard-title">
                {{ __('User Management') }}
            </h3>

            <!-- Summary Cards -->
            <div class="row">

                <div class="col-sm-12 col-lg-6">
                    <!-- class="shadow-sm"  style="border-radius: 12px;" -->
                    <div class="row">
                        @foreach($users_summary['counts_summary'] as $countSummary)
                        <div class="col-sm-6 col-lg-6">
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
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                </svg>
                                                @elseif($countSummary['title'] == "Active Users")
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                                    <path d="M15 19l2 2l4 -4" />
                                                </svg>
                                                @elseif($countSummary['title'] == "Department")
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

                </div>
                <div class="col-sm-12 col-lg-6">
                    <!-- <div class="card chart-card">
                        <div class="card-header">
                            <h5>User Distribution by Department</h5>
                        </div>
                        <div class="card-body">
                            <div id="user-department-chart" class="chart-container"></div>
                        </div>
                    </div> -->
                    <div class="row">
                        <!-- <div class="shadow-sm" style="border-radius: 12px;"> -->
                        <!-- <div class="card-header" style="background: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                            <h5 class="mb-0" style="font-weight: 600; color: #333;">User Distribution by Department</h5>
                        </div> -->
                        <h4 class="dashboard-title">
                            {{ __('User Distribution by Department') }}
                        </h4>

                        <div class="card-body p-4">
                            <div id="user-department-chart" class="chart-container"></div>
                        </div>
                    </div>

                </div>
                <!-- <div class="col-12">
                    <div class="card data-table">
                        <h4 class="dashboard-title">
                            {{ __('Department Roles Distribution') }}
                        </h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Department</th>
                                        <th class="text-center">No. of Roles</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users_summary['departments_summary']['dept_roles'] as $deptRole)
                                    <tr>
                                        <td class="text-center"><strong>{{$deptRole['dept_name']}}</strong></td>
                                        <td class="text-center">{{$deptRole['total_roles']}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- Data Visualization Section -->
            <!-- <div class="row data-visualization">

                <div class="col-lg-12">

                </div>
            </div> -->
        </div>

        <br>

        @endif


        <!-- Document Management Section -->
        @if(isset($documents_summary['documents_summary']['documents_counts_summary']))
        <div class="user-management-dashboard">

            <h4 class="dashboard-title">
                <!-- <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-files me-2" width="24"
                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M15 3v4a1 1 0 0 0 1 1h4"></path>
                    <path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2z"></path>
                    <path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2"></path>
                </svg> -->
                {{ __('Document Management') }}
            </h4>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-12 col-lg-12">
                        <div class="row">
                            @php $documents_counts_summary =
                            $documents_summary['documents_summary']['documents_counts_summary']; @endphp
                            @foreach($documents_counts_summary as $documnetType)
                            <div class="col-sm-12 col-lg-4">
                                <a href="javascript:void(0)"
                                    onclick="openDocumentListPopup('{{ $documnetType['title'] }}', '{{ $year }}')"
                                    class="card-link">
                                    <div class="card summary-card 
                                    @if($documnetType['title'] == 'Total Documents') card-red
                                    @elseif($documnetType['title'] == 'Approved Documents') card-purple
                                    @elseif($documnetType['title'] == 'Approval Pending Documents') card-blue
                                    @else card-lightorange @endif">
                                        <div class="card-body">
                                            <div class="card-content">
                                                <div class="card-icon">
                                                    @if($documnetType['title'] == "Total Documents")
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                        <path
                                                            d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                                        <path d="M9 12h6" />
                                                        <path d="M9 16h6" />
                                                    </svg>
                                                    @elseif($documnetType['title'] == "Approved Documents")
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                        <path
                                                            d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                                        <path d="M9 14l2 2l4 -4" />
                                                    </svg>
                                                    @elseif($documnetType['title'] == "Approval Pending Documents")
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                        <path d="M12 9v4" />
                                                        <path d="M12 16v.01" />
                                                    </svg>
                                                    @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                        <path
                                                            d="M3 21v-2a4 4 0 0 1 4 -4h4c.948 0 1.818 .33 2.504 .88" />
                                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                        <path d="M16 19h6" />
                                                    </svg>
                                                    @endif
                                                </div>
                                                <div class="card-text">
                                                    <div class="card-title">{{$documnetType['title']}}</div>
                                                    <div class="card-value">{{$documnetType['value']}}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    @if(isset($documents_summary['documents_summary']['category_documents_counts']))
                    <div class="col-lg-6">
                        <h4 class="dashboard-title">Document Types</h4>

                        <div class="card-body">
                            <div id="document-type-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    @endif
                    @if(isset($documents_summary['documents_summary']['department_documents_counts_summary']))
                    <div class="col-lg-6">

                        <h4 class="dashboard-title">Department-wise Documents</h4>

                        <div class="card-body">
                            <div id="department-document-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Risk Management Section -->
        @if(isset($risk_summary['risk_summary']))
        <div class="user-management-dashboard">
            <h4 class="dashboard-title">
                <!-- <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle me-2"
                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M12 9v4"></path>
                    <path
                        d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z">
                    </path>
                    <path d="M12 16h.01"></path>
                </svg> -->
                {{ __('Risk Management') }}
            </h4>
            <div class="card-body">
                <div class="row">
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


            </div>
            <div class="row mt-4">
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
        </div>

        @endif

        <!-- Tenants Section -->
        <!-- @if(isset($tenants_summary['tenants_summary']['counts_summary']) && !empty($tenants_summary))
    <div class="user-management-dashboard">
        <h4 class="dashboard-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building-community me-2"
                width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8"></path>
                <path d="M13 7l0 .01"></path>
                <path d="M17 7l0 .01"></path>
                <path d="M17 11l0 .01"></path>
                <path d="M17 15l0 .01"></path>
            </svg>
            {{ __('Tenant Management') }}
        </h4>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6 col-lg-4">
                    <div class="metric-card card card-sm hover-shadow"
                        onclick="window.location.href='{{ route('user.tenants.index') }}'">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="metric-icon me-3">
                                    <div class="bg-primary-lt avatar avatar-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-users" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path>
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <div class="metric-title text-muted">
                                        {{$tenants_summary['tenants_summary']['counts_summary']['title']}}</div>
                                    <div class="metric-value h2">
                                        {{$tenants_summary['tenants_summary']['counts_summary']['value']}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tenant Details</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Tenant Name</th>
                                        <th>Address</th>
                                        <th class="text-end">Users</th>
                                        <th class="text-end">Modules</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tenants_summary['tenants_summary']['tenants_list'] as $tenant)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-xs me-2"
                                                    style="background-color: {{ \App\Helpers\ColorHelper::generateColor($tenant['tenant_name']) }}">{{ substr($tenant['tenant_name'], 0, 1) }}</span>
                                                {{$tenant['tenant_name']}}
                                            </div>
                                        </td>
                                        <td>{{$tenant['tenant_location']}}</td>
                                        <td class="text-end">
                                            <a href="javascript:void(0)" data-tenant-id="{{$tenant['tenant_id']}}"
                                                data-modal-type="users" class="open-modal badge bg-primary">
                                                {{$tenant['user_count']}}
                                            </a>
                                        </td>
                                        <td class="text-end">
                                            <a href="javascript:void(0)" data-tenant-id="{{$tenant['tenant_id']}}"
                                                data-modal-type="modules" class="open-modal badge bg-primary">
                                                <?php
                                                    $modules = explode(',', $tenant['modules']);
                                                    $modules = array_diff($modules, array('1', '12', '17'));
                                                    echo count($modules);
                                                    ?>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Subscription Overview</h3>
                        </div>
                        <div class="card-body">
                            <div id="tenant-subcription-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif -->
        @if(isset($tenants_summary['tenants_summary']['counts_summary']) && !empty($tenants_summary))
        <div class="col-sm-12">
            <div class="user-management-dashboard">
                <h3 class="dashboard-title">
                    <!-- <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building-community me-2"
                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8" />
                    <path d="M13 7l0 .01" />
                    <path d="M17 7l0 .01" />
                    <path d="M17 11l0 .01" />
                    <path d="M17 15l0 .01" />
                </svg> -->
                    {{ __('Tenant Management') }}
                </h3>

                <div class="row summary-cards">
                    <div class="col-sm-12 col-lg-4">
                        <a href="javascript:void(0)" onclick="window.location.href='{{ route('user.tenants.index') }}'"
                            class="card-link">
                            <div class="card summary-card card-blue">
                                <div class="card-body">
                                    <div class="card-content">
                                        <div class="card-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                            </svg>
                                        </div>
                                        <div class="card-text">
                                            <div class="card-title">
                                                {{ $tenants_summary['tenants_summary']['counts_summary']['title'] }}
                                            </div>
                                            <div class="card-value">
                                                {{ $tenants_summary['tenants_summary']['counts_summary']['value'] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-6">

                        <h4 class="dashboard-title">Tenant Details</h4>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-vcenter card-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tenant Name</th>
                                            <th>Address</th>
                                            <th class="text-end">Users</th>
                                            <th class="text-end">Modules</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tenants_summary['tenants_summary']['tenants_list'] as $tenant)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="avatar avatar-xs me-2"
                                                        style="background-color: {{ \App\Helpers\ColorHelper::generateColor($tenant['tenant_name']) }}">
                                                        {{ substr($tenant['tenant_name'], 0, 1) }}
                                                    </span>
                                                    {{ $tenant['tenant_name'] }}
                                                </div>
                                            </td>
                                            <td>{{ $tenant['tenant_location'] }}</td>
                                            <td class="text-end">
                                                <a href="javascript:void(0)" data-tenant-id="{{ $tenant['tenant_id'] }}"
                                                    data-modal-type="users"
                                                    class="open-modal badge bg-primary text-white">
                                                    {{ $tenant['user_count'] }}
                                                </a>
                                            </td>
                                            <td class="text-end">
                                                <a href="javascript:void(0)" data-tenant-id="{{ $tenant['tenant_id'] }}"
                                                    data-modal-type="modules"
                                                    class="open-modal badge bg-primary text-white">
                                                    <?php
                                                    $modules = explode(',', $tenant['modules']);
                                                    $modules = array_diff($modules, ['1', '12', '17']);
                                                    echo count($modules);
                                                    ?>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h4 class="dashboard-title">Subscription Overview</h4>

                        <div class="card-body">
                            <div id="tenant-subcription-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        @endif

        <!-- TA Dashboard Section -->
        @if(!empty($TAdashboard))
        <div class="col-sm-12">
            <div class="user-management-dashboard">
                <div class="col-sm-12 col-lg-12">
                    <h3 class="dashboard-title">
                        {{ __('TA Dashboard') }}
                    </h3>
                    <div class="row summary-cards">
                        @foreach($TAdashboard['counts_summary'] as $key => $documnetType)
                        <div class="col-sm-6 col-lg-3">
                            <a href="javascript:void(0)" class="card-link">
                                <div class="card summary-card 
                                        @if($key == 'reports') card-red
                                        @elseif($key == 'findings') card-purple
                                        @elseif($key == 'asset_classes_impact') card-blue
                                        @else card-orange @endif">
                                    <div class="card-body">
                                        <div class="card-content">
                                            <div class="card-icon">
                                                @if($key == "reports")
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                    <path
                                                        d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                                    <path d="M9 12h6" />
                                                    <path d="M9 16h6" />
                                                </svg>
                                                @elseif($key == "findings")
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M11.5 21h-5.5a1 1 0 0 1 -1 -1v-16a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v7" />
                                                    <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                                    <path d="M20.2 20.2l1.8 1.8" />
                                                </svg>
                                                @elseif($key == "asset_classes_impact")
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M13.256 20.473c-.855 .907 -2.583 .643 -2.931 -.79a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.07 .26 1.488 1.29 1.254 2.15" />
                                                    <path d="M19 16l-2 3h4l-2 3" />
                                                    <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                </svg>
                                                @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                    <path
                                                        d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                                    <path d="M14 11h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" />
                                                    <path d="M12 17v1m0 -8v1" />
                                                </svg>
                                                @endif
                                            </div>
                                            <div class="card-text">
                                                <div class="card-title">{{ ucwords(str_replace('_', ' ', $key)) }}</div>
                                                <div class="card-value">{{$documnetType ?? '0'}}
                                                    @if($key == "reports")
                                                    <a href="{{ route('user.indian_compliance.technical.reportShow') }}"
                                                        class="btn btn-sm btn-outline-light me-1" title="View Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                            </path>
                                                            <circle cx="12" cy="12" r="3"></circle>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('user.indian_compliance.technical.downloadReport') }}"
                                                        class="btn btn-sm btn-outline-light"
                                                        title="Download Excel Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="7 10 12 15 17 10"></polyline>
                                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                                        </svg>
                                                    </a>
                                                    @elseif($key == "findings")
                                                    <a href="{{ route('user.indian_compliance.technical.findingreportShow') }}"
                                                        class="btn btn-sm btn-outline-light me-1" title="View Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                            </path>
                                                            <circle cx="12" cy="12" r="3"></circle>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('user.indian_compliance.technical.downloadfindingReport') }}"
                                                        class="btn btn-sm btn-outline-light"
                                                        title="Download Excel Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="7 10 12 15 17 10"></polyline>
                                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                                        </svg>
                                                    </a>
                                                    @elseif($key == "asset_classes_impact")
                                                    <a href="{{ route('user.indian_compliance.technical.asset_class_impact_reportShow') }}"
                                                        class="btn btn-sm btn-outline-light me-1" title="View Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                            </path>
                                                            <circle cx="12" cy="12" r="3"></circle>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('user.indian_compliance.technical.downloadAssetClassImpactReport') }}"
                                                        class="btn btn-sm btn-outline-light"
                                                        title="Download Excel Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="7 10 12 15 17 10"></polyline>
                                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                                        </svg>
                                                    </a>
                                                    @else
                                                    <a href="{{ route('user.indian_compliance.technical.biareportShow') }}"
                                                        class="btn btn-sm btn-outline-light me-1" title="View Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                            </path>
                                                            <circle cx="12" cy="12" r="3"></circle>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('user.indian_compliance.technical.downloadBIAReport') }}"
                                                        class="btn btn-sm btn-outline-light"
                                                        title="Download Excel Report">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="7 10 12 15 17 10"></polyline>
                                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                                        </svg>
                                                    </a>
                                                    @endif

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>

                    <div class="row mt-4">
                        @if(!empty($TAdashboard['typeCountForPie']))
                        <div class="col-lg-4">
                            <h3 class="dashboard-title">Report Types</h3>
                            <div class="card-body">
                                <div id="report-type-pie-chart" style="height: 300px;"></div>
                            </div>
                        </div>
                        @endif
                        @if(!empty($TAdashboard['vulnerabilitieCountForPie']))
                        <div class="col-lg-4">
                            <h3 class="dashboard-title">Vulnerability Severity</h3>
                            <div class="card-body">
                                <div id="vulnerabilitie-pie-chart" style="height: 300px;"></div>
                            </div>
                        </div>
                        @endif
                        @if(!empty($TAdashboard['riskCountForPie']))
                        <div class="col-lg-4">
                            <h3 class="dashboard-title">Risk Levels</h3>
                            <div class="card-body">
                                <div id="risk-pie-chart" style="height: 300px;"></div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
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
@include('user.partials.dashboard_scripts')
@stop