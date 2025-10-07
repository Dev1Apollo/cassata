@extends('user.layouts.layout')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.IndianCompliance.sebi.partials.tabmenu')
        <br />
        @include('user.partials.flash')
        <br />
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <a style="color: #b787a7;" href="https://www.sebi.gov.in/legal/circulars/aug-2024/cybersecurity-and-cyber-resilience-framework-cscrf-for-sebi-regulated-entities-res-_85964.html" target="_blank" onclick="return confirmExit(event);">
                        {{ $title }}
                    </a>
                </h2>

            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/indian-compliance/sebi-cs')}}" method="get">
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
@include('user.IndianCompliance.sebi.partials.dashboard')
@stop
@section('javascript')
@parent
@include('user.IndianCompliance.sebi.partials.scripts')
@stop