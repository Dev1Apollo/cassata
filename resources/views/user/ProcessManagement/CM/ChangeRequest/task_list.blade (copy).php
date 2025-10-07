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
                </div>
            </div>

            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.process_management.cm.changeRequestTaskCreate",["change_request_id" => $cr_id,"BIA_id" => $bia_id,"year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add Task') }}
                    </a>
                    <a href="{{ route("user.process_management.cm.bia_list",["id" => $cr_id]) }}" class="btn btn-primary d-none d-sm-inline-block">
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
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <th>
                                    {{ __('Sr No.') }}
                                </th>
                                <!-- <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('BIA ID') }}</th> -->
                                <th>{{ __('Task ID') }}</th>
                                <th class="text-center">{{ __('Description') }}</th>
                                <th class="text-center">{{ __('Owner') }}</th>
                                <th class="text-center">{{ __('Due Date') }}</th>
                                <th class="text-center">{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.ProcessManagement.CM.ChangeRequest.partials.scripts_task')
@stop