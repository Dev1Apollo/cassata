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
                    <a style="color: #b787a7;" href="https://www.sama.gov.sa/en-US/RulesInstructions/CyberSecurity/Cyber%20Security%20Framework.pdf" target="_blank" onclick="return confirmExit(event);">
                        {{ $title }}
                    </a>

                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++)
                            <option value="{{$y}}" @if($year==$y) {{ 'selected' }} @endif>{{$y}}</option>
                            @endfor
                    </select>
                </div>
            </div>
        </div>

    </div>
</div>
@include('user.KSA_compliance.csf.partials.dashboard')
@stop
@section('javascript')
@parent
@include('user.KSA_compliance.csf.partials.scripts')
@stop