@extends('user.layouts.layout')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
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
                    <a href="{{ route('user.hardware.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add Hardware') }}
                    </a>
                    <a href="{{ route('user.hardware.hardware_export') }}" class="btn btn-success d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-xls">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                            <path d="M4 15l4 6" />
                            <path d="M4 21l4 -6" />
                            <path d="M17 20.25c0 .414 .336 .75 .75 .75h1.25a1 1 0 0 0 1 -1v-1a1 1 0 0 0 -1 -1h-1a1 1 0 0 1 -1 -1v-1a1 1 0 0 1 1 -1h1.25a.75 .75 0 0 1 .75 .75" />
                            <path d="M11 15v6h3" />
                        </svg>
                        {{ __('Export') }}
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
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered" id="Datatable">
                        <thead class="text-center">
                            <tr>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Category') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sub-Category') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Hostname') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Make') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Model') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Purchase Date') }}
                                </th>
                                <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Status') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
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
@include('user.ProcessManagement.AM.hardware.partials.scripts')
@stop