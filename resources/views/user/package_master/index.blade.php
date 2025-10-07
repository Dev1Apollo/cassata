@extends('user.layouts.layout')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            @if(in_array('package_masters_create', $user_permissions))
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.package_masters.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add Package') }}
                    </a>
                </div>
            </div>
            @endif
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
                        <thead>
                            <tr>
                                <!-- <th width="5%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th width="15%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Sku No.') }}
                                </th>
                                <th width="15%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Country Name') }}
                                </th>
                                <th width="10%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Currency Type') }}
                                </th>
                                <th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Module Name') }}
                                </th>
                                <th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Price') }}
                                </th>
                                <th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Tax') }}
                                </th>
                                <th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
                                    {{ __('Actions') }}
                                </th>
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
@include('user.package_master.partials.scripts')
@stop