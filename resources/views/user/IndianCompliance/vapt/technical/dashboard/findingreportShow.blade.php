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
                    <a href="{{ route('user.indian_compliance.technical.downloadfindingReport') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                            <path d="M7 11l5 5l5 -5" />
                            <path d="M12 4l0 12" />
                        </svg>
                        {{ __('Download') }}
                    </a>
                    <a href="{{ route('user.indian_compliance.technical.vapt_dashboard') }}" class="btn btn-primary d-none d-sm-inline-block">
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
                            <thead class="text-center">
                                <tr>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Sr No.') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Finding ID') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Asset Class') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Reported Date') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Status') }}
                                    </th>

                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Stage') }}
                                    </th>
                                    <!-- <th width="10%" style="background-color: #B784A7; color: white;">
                                        {{ __('Action') }}
                                    </th> -->

                                </tr>
                            </thead>
                            <tbody class="table-tbody text-center"></tbody>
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
@include('user.IndianCompliance.vapt.technical.dashboard.partials.scriptsfinding')
@stop