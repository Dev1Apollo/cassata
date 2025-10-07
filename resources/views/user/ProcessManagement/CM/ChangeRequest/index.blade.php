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
                    <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++)
                            <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                            @endfor
                    </select>

                </div>
            </div>

            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.process_management.cm.changeRequestCreate",["year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add Change Request') }}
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
                                <!-- <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Change ID') }}</th>
                                <th style="min-width: 100px; background-color: #B784A7; color: white;" class="text-center">{{ __('Title') }}</th>
                                <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Status') }}</th>
                                <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Raised By') }}</th>
                                <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Date Created') }}</th>
                                <!-- <th style="min-width: 100px; background-color: #B784A7; color: white;" class="text-center">{{ __('Impact assessment ') }}</th>
                                <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('CAB Approval') }}</th> -->
                                <!-- <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Action Required') }}</th>
								<th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Risk Treatment Plan') }}</th> -->
                                <!-- <th style="min-width: 100px;background-color: #B784A7; color: white;" class="text-center">{{ __('Status') }}</th> -->
                                <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('user.ProcessManagement.CM.ChangeRequest.partials.dashboard')
@stop
@section('javascript')
@parent
@include('user.ProcessManagement.CM.ChangeRequest.partials.scripts')
@stop