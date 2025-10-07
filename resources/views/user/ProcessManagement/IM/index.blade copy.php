@extends('user.layouts.layout')
@section('content')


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
                    <a href="{{ route('user.process_management.im.create',['year' =>$year]) }}"
                        class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Record New') }}
                    </a>
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/process-management/im/record-incident')}}" method="get">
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
        <div class="card">
            <div class="card-body">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered" id="Datatable">
                        <thead class="text-center">
                            <tr>
                                <!-- <th  style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Incident ID') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Ticket Number') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Assigned to') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Reported Datetime') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Is the data involved "Personal data"?') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Status') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Resolved Datetime') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Resolved By') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Closed Datetime') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Closed By') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
                                    {{ __('Linked documents') }}
                                </th>
                                <th style="background-color: #B784A7; color: white;">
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
@include('user.ProcessManagement.IM.partials.scripts')
@stop