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

        <div class="col-12">
            <div class="row row-cards">
                @foreach($users_summary['counts_summary'] as $countSummary)
                <div class="col-sm-6 col-lg-3">

                    <!-- <a href="@if($countSummary['title'] == 'Total Users' || $countSummary['title'] == 'Active Users' || $countSummary['title'] == 'Inactive Users') {{ route('user.users.index') }} @elseif($countSummary['title'] == 'Department') {{ route('user.departments.index') }} @else {{ '#' }} @endif"> -->
                    <a href="javascript:void(0)"
                        onclick="openUserListPopup('{{ $countSummary['title'] }}', '{{ $year }}')" class="card-link">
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
                <div class="card">
                    <div class="card-body">
                        <div id="user-department-chart"></div>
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
@include('user.users.partials.dashboard_scripts')
@stop