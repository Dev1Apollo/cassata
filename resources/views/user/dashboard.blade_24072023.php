@extends('user.layouts.layout')
@section('content')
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
<!-- Page body -->
<div class="page-body">
    <div class="container-fluid">
        @if(isset($users_summary['counts_summary']) && !empty($users_summary))
        <h4>
            {{ __('User Management') }}
        </h4>
        <div class="col-12">
            <div class="row row-cards">
                @foreach($users_summary['counts_summary'] as $countSummary)
                <div class="col-sm-6 col-lg-3">

                    <!-- <a href="@if($countSummary['title'] == 'Total Users' || $countSummary['title'] == 'Active Users' || $countSummary['title'] == 'Inactive Users') {{ route('user.users.index') }} @elseif($countSummary['title'] == 'Department') {{ route('user.departments.index') }} @else {{ '#' }} @endif"> -->
                    <a href="@if($countSummary['title'] == 'Total Users' || $countSummary['title'] == 'Active Users' || $countSummary['title'] == 'Inactive Users' || $countSummary['title'] == 'Department') javascript:void(0) javascript:void(0) @else {{ '#' }} @endif"
                        onclick="@if($countSummary['title'] == 'Total Users' || $countSummary['title'] == 'Active Users' || $countSummary['title'] == 'Inactive Users' || $countSummary['title'] == 'Department')openUserListPopup('{{ $countSummary['title'] }}', '{{ $year }}')  @endif"
                        class="card-link">
                        <div
                            class="card card-sm @if($countSummary['title'] == 'Total Users') {{ 'bg-peach' }} 
                        @elseif($countSummary['title']=='Active Users') {{ 'bg-purple' }} 
                        @elseif($countSummary['title'] == 'Department') {{ 'bg-cyan' }} @else {{ 'bg-lightorange' }} @endif">
                            <div class="card-body">
                                <div class="row align-items-center">

                                    @if($countSummary['title'] == "Total Users")
                                    <div class="col-auto">
                                        <span class="bg-white text-peach avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium text-title">
                                            {{$countSummary['title']}}
                                        </div>
                                        <div class="text-peach">
                                            {{$countSummary['value']}}
                                        </div>
                                    </div>
                                    @elseif($countSummary['title'] == "Active Users")
                                    <div class="col-auto">
                                        <span class="bg-white text-purple avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-user-check">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                                <path d="M15 19l2 2l4 -4" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium text-title">
                                            {{$countSummary['title']}}
                                        </div>
                                        <div class="text-purple">
                                            {{$countSummary['value']}}
                                        </div>
                                    </div>
                                    @elseif($countSummary['title'] == "Department")
                                    <div class="col-auto">
                                        <span class="bg-white text-cyan avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-sitemap">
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
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium text-title">
                                            {{$countSummary['title']}}
                                        </div>
                                        <div class="text-cyan">
                                            {{$countSummary['value']}}
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-auto">
                                        <span class="bg-white text-lightorange avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-users-minus">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.948 0 1.818 .33 2.504 .88" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M16 19h6" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium text-title">
                                            {{$countSummary['title']}}
                                        </div>
                                        <div class="text-lightorange">
                                            {{$countSummary['value']}}
                                        </div>
                                    </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        <br>

        <div class="row row-cards">
            <div class="col-lg-6">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-bordered">
                            <thead>
                                <tr>
                                    <th width="50%" class="text-center" style="background-color: #B784A7; color: white">
                                        Department</th>
                                    <th width="50%" class="text-center" style="background-color: #B784A7; color: white">
                                        No. of Roles</th>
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
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="user-department-chart"></div>
                    </div>
                </div>
            </div>

        </div>
        @endif
        @if(isset($documents_summary['documents_summary']['documents_counts_summary']))
        <br />
        <h4>
            {{ __('Document Management') }}
        </h4>
        <div class="row row-cards">
            @foreach($documents_summary['documents_summary']['documents_counts_summary'] as $documnetType)
            <div class="col-sm-6 col-lg-4">
                <!-- <a href="{{ route('user.documents.index') }} "> -->
                <a href="javascript:void(0)"
                    onclick="openDocumentListPopup('{{ $documnetType['title'] }}', '{{ $year }}')" class="card-link">
                    <div
                        class="card card-sm @if($documnetType['title'] == 'Total Documents') {{ 'bg-peach' }} @elseif($documnetType['title'] =='Approved Documents') {{ 'bg-purple' }} @elseif($documnetType['title'] == 'Approval Pending Documents') {{ 'bg-cyan' }} @else {{ 'bg-lightorange' }} @endif">
                        <div class="card-body">
                            <div class="row align-items-center">

                                @if($documnetType['title'] == "Total Documents")
                                <div class="col-auto">
                                    <span class="bg-white text-peach avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-text">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                            <path
                                                d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                            <path d="M9 12h6" />
                                            <path d="M9 16h6" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-peach">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @elseif($documnetType['title'] == "Approved Documents")
                                <div class="col-auto">
                                    <span class="bg-white text-purple avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-check">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                            <path
                                                d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                            <path d="M9 14l2 2l4 -4" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-purple">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @elseif($documnetType['title'] == "Approval Pending Documents")
                                <div class="col-auto">
                                    <span class="bg-white text-cyan avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-exclamation-circle">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                            <path d="M12 9v4" />
                                            <path d="M12 16v.01" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-cyan">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @else
                                <div class="col-auto">
                                    <span class="bg-white text-lightorange avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-users-minus">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.948 0 1.818 .33 2.504 .88" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M16 19h6" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-lightorange">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <br />
        <div class="row row-cards">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="document-type-chart">

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="department-document-chart">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if(isset($risk_summary['risk_summary']))
        <br />
        <h4>
            {{ __('Risk Management') }}
        </h4>
        <div class="row row-cards mt-4">
            <div class="col-lg-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="risk-category-semi-donut-chart">
                            </div>
                        </div>
                    </div>
                </div>
                <br />
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="risk-status-Semi Donut-chart">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div id="action-required-pyramid-chart">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div id="risk-rating-bar-chart">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row row-cards mt-4">

        </div>
        <div class="row row-cards mt-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="Risk-user-pyramid-chart">
                        </div>
                    </div>
                </div>
            </div>



        </div>
        @endif


        @if(isset($tenants_summary['tenants_summary']['counts_summary']) && !empty($tenants_summary))
        <div class="col-12">
            <div class="row row-cards">

                <div class="col-sm-6 col-lg-4">
                    <a href="{{ route('user.tenants.index') }}">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-primary text-white avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{$tenants_summary['tenants_summary']['counts_summary']['title']}}
                                        </div>
                                        <div class="text-secondary">
                                            {{$tenants_summary['tenants_summary']['counts_summary']['value']}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
        <br>

        <div class="row row-cards">
            <div class="col-lg-6">
                <div class="card ">
                    <div class="table-scroll">
                        <table class="table table-vcenter table-bordered " cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="background-color: #B784A7; color: white">Tenant Name
                                    </th>
                                    <th class="text-center" style="background-color: #B784A7; color: white">Address</th>
                                    <th class="text-center" style="background-color: #B784A7; color: white">No. of
                                        <br />Users
                                    </th>
                                    <th class="text-center" style="background-color: #B784A7; color: white">No. of
                                        <br />Subscribe <br />Modelues
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tenants_summary['tenants_summary']['tenants_list'] as $tenant)
                                <tr>
                                    <td class="text-center">{{$tenant['tenant_name']}}</td>
                                    <td class="text-center">{{$tenant['tenant_location']}}</td>
                                    <td class="text-center">
                                        <a href="javascript:void(0)" data-tenant-id="{{$tenant['tenant_id']}}"
                                            data-modal-type="users" class="open-modal">
                                            {{$tenant['user_count']}}
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="javascript:void(0)" data-tenant-id="{{$tenant['tenant_id']}}"
                                            data-modal-type="modules" class="open-modal">
                                            <!-- {{count(explode(',',$tenant['modules']))}} -->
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
                    <div class="card-body">
                        <div id="tenant-subcription-chart"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if(!empty($TAdashboard))
        <br>
        <h4>
            {{ __('TA Dashboard') }}
        </h4>
        <div class="row row-cards">
            @foreach($TAdashboard['counts_summary'] as $key => $documnetType)
            <div class="col-sm-6 col-lg-3">
                <!-- <a href="#"> -->
                <div
                    class="card card-sm @if($key == 'reports') {{ 'bg-peach' }} @elseif($key =='findings') {{ 'bg-purple' }} @elseif($key == 'asset_classes_impact') {{ 'bg-cyan' }} @else {{ 'bg-lightorange' }} @endif">
                    <div class="card-body">
                        <div class="row align-items-center">

                            @if($key == "reports")
                            <div class="col-auto">
                                <span class="bg-white text-peach avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-text">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                        <path
                                            d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M9 12h6" />
                                        <path d="M9 16h6" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium text-title">
                                    {{ ucwords(str_replace('_', ' ', $key)) }}
                                </div>
                                <div class="text-peach">
                                    {{$documnetType}}
                                </div>
                                <div style="text-align: end !important;">
                                    <a href="{{ route('user.indian_compliance.technical.reportShow') }}"
                                        title="View Report">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path
                                                d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('user.indian_compliance.technical.downloadReport') }}"
                                        title="Download Excel Report" class="btn-download-excel">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                            <path d="M7 11l5 5l5 -5" />
                                            <path d="M12 4l0 12" />
                                        </svg>
                                    </a>
                                </div>

                            </div>
                            @elseif($key == "findings")
                            <div class="col-auto">
                                <span class="bg-white text-purple avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-device-tablet-search">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M11.5 21h-5.5a1 1 0 0 1 -1 -1v-16a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v7" />
                                        <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                        <path d="M20.2 20.2l1.8 1.8" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium text-title">
                                    {{ ucwords(str_replace('_', ' ', $key)) }}
                                </div>
                                <div class="text-purple">
                                    {{$documnetType}}
                                </div>
                                <div style="text-align: end !important;">
                                    <a href="{{ route('user.indian_compliance.technical.findingreportShow') }}"
                                        title="View Report">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path
                                                d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('user.indian_compliance.technical.downloadfindingReport') }}"
                                        title="Download Excel Report" class="btn-download-excel">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                            <path d="M7 11l5 5l5 -5" />
                                            <path d="M12 4l0 12" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            @elseif($key == "asset_classes_impact")
                            <div class="col-auto">
                                <span class="bg-white text-cyan avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-settings-bolt">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M13.256 20.473c-.855 .907 -2.583 .643 -2.931 -.79a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.07 .26 1.488 1.29 1.254 2.15" />
                                        <path d="M19 16l-2 3h4l-2 3" />
                                        <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium text-title">
                                    {{ ucwords(str_replace('_', ' ', $key)) }}
                                </div>
                                <div class="text-cyan">
                                    {{$documnetType}}
                                </div>
                                <div style="text-align: end !important;">
                                    <a href="{{ route('user.indian_compliance.technical.asset_class_impact_reportShow') }}"
                                        title="View Report">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path
                                                d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('user.indian_compliance.technical.downloadAssetClassImpactReport') }}"
                                        title="Download Excel Report" class="btn-download-excel">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                            <path d="M7 11l5 5l5 -5" />
                                            <path d="M12 4l0 12" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            @else
                            <div class="col-auto">
                                <span class="bg-white text-lightorange avatar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-report-money">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                        <path
                                            d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M14 11h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" />
                                        <path d="M12 17v1m0 -8v1" />
                                    </svg>
                                </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium text-title">
                                    {{ ucwords(str_replace('_', ' ', $key)) }}
                                </div>
                                <div class="text-lightorange">
                                    {{$documnetType ?? '0'}}
                                </div>
                                <div style="text-align: end !important;">

                                    <a href="{{ route('user.indian_compliance.technical.biareportShow') }}"
                                        title="View Report">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path
                                                d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                        </svg>
                                    </a>

                                    <a href="{{ route('user.indian_compliance.technical.downloadBIAReport') }}"
                                        title="Download Excel Report" class="btn-download-excel">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                            <path d="M7 11l5 5l5 -5" />
                                            <path d="M12 4l0 12" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
                <!-- </a> -->
            </div>
            @endforeach
        </div>
        <br />
        <div class="row row-cards">
            @if(!empty($TAdashboard['typeCountForPie']))
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div id="report-type-pie-chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif
            @if(!empty($TAdashboard['vulnerabilitieCountForPie']))
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div id="vulnerabilitie-pie-chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif
            @if(!empty($TAdashboard['riskCountForPie']))
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div id="risk-pie-chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif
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