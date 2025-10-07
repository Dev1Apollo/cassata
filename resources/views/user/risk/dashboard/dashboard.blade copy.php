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
                    <form action="{{url('/user/risk/dashboard')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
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
        @if(isset($risk_summary['risk_summary']))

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

    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.risk.dashboard.partials.dashboard_scripts')
@stop