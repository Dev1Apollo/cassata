@extends('user.layouts.layout')
@section('content')
<!-- <style type="text/css">
table td {
    border-top: thin solid; 
    border-bottom: thin solid;
}

table tr {
    border-top: thin solid; 
    border-bottom: thin solid;
}
</style> -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if(isset($year) && $year==$y)
                            selected @endif>{{$y}}</option>
                            @endfor
                    </select>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    @include('user.risk.threats.partials.menu')
    @if($editAccess && isset($bia_details['is_final']) && $bia_details['is_final'] ==1)
    <div class="container-fluid">
        @if(isset($threat_defination['is_final']) && $threat_defination['is_final'] ==1)
        @include('user.risk.threat_definations.partials.listing')
        @else
        @if(isset($threat_details['threat']['created_by']) && $threat_details['threat']['created_by'] ==
        auth()->user()->id)
        @if(isset($threat_details['threat']['threat_columns']) && !empty($threat_details['threat']['threat_columns']))
        <form id="updateThreatDefination" action="javascript:;" method="post" autocomplete="off">@csrf
            @include('user.risk.threat_definations.partials.form')
        </form>
        @else
        <div class="empty">
            <div class="empty-img"><img src="./static/illustrations/undraw_quitting_time_dm8t.svg" height="128" alt="">
            </div>
            <p class="empty-title">Nothing found</p>
            <p class="empty-subtitle text-secondary">
                No data found for year ({{$year}}). Please contact risk guardian.
            </p>
        </div>
        @endif
        @endif
        @endif
    </div>
    @else
    @if(isset($threat_defination['is_final']) && $threat_defination['is_final'] ==1)
    @include('user.risk.threat_definations.partials.listing')
    @else
    <div class="empty">
        <div class="empty-img"><img src="./static/illustrations/undraw_quitting_time_dm8t.svg" height="128" alt="">
        </div>
        <p class="empty-title">Nothing found</p>
        <p class="empty-subtitle text-secondary">
            No data found for year ({{$year}}). Please contact risk guardian.
        </p>
    </div>
    @endif
    @endif
</div>
@stop
@section('javascript')
@parent
@include('user.risk.threat_definations.partials.scripts')
@stop