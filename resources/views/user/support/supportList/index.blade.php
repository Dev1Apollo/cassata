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
                    <a href="#" data-bs-toggle="modal" data-bs-target="#ticketModal" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add Ticket') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->user_type == "tenant_master")
@include('user.support.supportList.partials.tabmenu')
@endif
<!-- Page body -->
<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered" id="Datatable">
                        <thead class="text-center">
                            <tr>
                                <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('Ticket Id') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('Created On') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('Module') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Type') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Priority') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Expected Time') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Title') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Description') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('Status') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody text-center"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@stop
@section('javascript')
@parent
@include('user.support.supportList.partials.scripts')
@stop