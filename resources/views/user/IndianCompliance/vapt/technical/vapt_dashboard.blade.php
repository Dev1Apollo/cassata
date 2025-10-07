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
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/indian-compliance/technical/vapt/dashboard')}}" method="get">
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
<div class="page-body">
    <div class="container-fluid">


        <div class="row summary-cards">
            @foreach($dashboard['counts_summary'] as $key => $documnetType)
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
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                        <path
                                            d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M9 12h6" />
                                        <path d="M9 16h6" />
                                    </svg>
                                    @elseif($key == "findings")
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M11.5 21h-5.5a1 1 0 0 1 -1 -1v-16a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v7" />
                                        <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                        <path d="M20.2 20.2l1.8 1.8" />
                                    </svg>
                                    @elseif($key == "asset_classes_impact")
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M13.256 20.473c-.855 .907 -2.583 .643 -2.931 -.79a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.07 .26 1.488 1.29 1.254 2.15" />
                                        <path d="M19 16l-2 3h4l-2 3" />
                                        <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                    </svg>
                                    @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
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
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                </path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('user.indian_compliance.technical.downloadReport') }}"
                                            class="btn btn-sm btn-outline-light" title="Download Excel Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7 10 12 15 17 10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                        </a>
                                        @elseif($key == "findings")
                                        <a href="{{ route('user.indian_compliance.technical.findingreportShow') }}"
                                            class="btn btn-sm btn-outline-light me-1" title="View Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                </path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('user.indian_compliance.technical.downloadfindingReport') }}"
                                            class="btn btn-sm btn-outline-light" title="Download Excel Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7 10 12 15 17 10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                        </a>
                                        @elseif($key == "asset_classes_impact")
                                        <a href="{{ route('user.indian_compliance.technical.asset_class_impact_reportShow') }}"
                                            class="btn btn-sm btn-outline-light me-1" title="View Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                </path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('user.indian_compliance.technical.downloadAssetClassImpactReport') }}"
                                            class="btn btn-sm btn-outline-light" title="Download Excel Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7 10 12 15 17 10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                        </a>
                                        @else
                                        <a href="{{ route('user.indian_compliance.technical.biareportShow') }}"
                                            class="btn btn-sm btn-outline-light me-1" title="View Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z">
                                                </path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('user.indian_compliance.technical.downloadBIAReport') }}"
                                            class="btn btn-sm btn-outline-light" title="Download Excel Report">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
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

        <br />
        <div class="row">
            <!--<div class="row-cards">-->
            @if(!empty($dashboard['typeCountForPie']))
            <div class="col-lg-4">
                <h3 class="dashboard-title">Report Types</h3>
                <div id="report-type-pie-chart"></div>
            </div>
            @endif
            @if(!empty($dashboard['vulnerabilitieCountForPie']))
            <div class="col-lg-4">
                <h3 class="dashboard-title">Vulnerability Severity</h3>
                <div id="vulnerabilitie-pie-chart"></div>
            </div>
            @endif
            @if(!empty($dashboard['riskCountForPie']))
            <div class="col-lg-4">
                <h3 class="dashboard-title">Risk Levels</h3>
                <div id="risk-pie-chart"></div>
            </div>
            @endif
            <!--</div>-->
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
@include('user.IndianCompliance.vapt.technical.partials.dashboard_scripts')
@stop