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
                    <a href="{{ route('user.indian_compliance.technical.assetClassImpactCreate',["id" => $id ?? '',"year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add Asset Class Impact') }}
                    </a>

                    <a href="{{ route('user.indian_compliance.technical.findingList', $vapt_id ?? '') }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                    <form action="{{url('/user/indian-compliance/technical/asset-class-impact/list/'.$id ?? '')}}" method="get">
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
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div id="table-default" style="  overflow-x: auto;">
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead class="text-center">
                                <tr>
                                    <!-- <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Sr No.') }}
                                    </th> -->
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Assessment ID') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Asset class') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Assessment Date') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Status') }}
                                    </th>
                                    <th width="10%" style="background-color: #B784A7; color: white;">
                                        {{ __('Action') }}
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
</div>

@stop
@section('javascript')
@parent
@include('user.IndianCompliance.vapt.technical.partials.scriptsassetClassImpactList')
@stop