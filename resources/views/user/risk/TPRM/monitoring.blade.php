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
            @if(in_array('questionnaire_create', $user_permissions))
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- <a href="{{ route("user.tprm.create") }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add TPRA') }}
                    </a> -->
                </div>
            </div>
            @endif
            <!-- <div class="col-auto ms-auto d-print-none">
                <h1>Coming Soon</h1>
            </div> -->
        </div>
    </div>
</div>


@include('user.risk.TPRM.partials.monitoring')
@stop
@section('javascript')
@parent
@include('user.risk.TPRM.partials.scripts_monitoring')
@stop