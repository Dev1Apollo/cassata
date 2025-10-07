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
                    <a href="{{ route("user.privacy_services.compliance.ropa.create",["year" => $year]) }}"
                        class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add ROPA') }}
                    </a>
                    <form action="{{url('/user/privacy-services/compliance/ropa')}}" method="get">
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
                                <!-- <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Reference No') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Created On') }}
                                </th>

                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Date') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Department') }}
                                </th>
                                <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Assigned') }}
                                </th>
                                <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Status') }}
                                </th>
                                <!-- <th width="11%" style="background-color: #B784A7; color: white;">
                                    {{ __('Created Name') }}
                                </th> -->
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
@stop

@section('javascript')
@parent
@include('user.privacy_services.compliance.ropa.partials.scripts')
@stop