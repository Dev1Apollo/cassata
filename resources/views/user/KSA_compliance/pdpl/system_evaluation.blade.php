@extends('user.layouts.layout')
@section('content')
@include('user.KSA_compliance.pdpl.partials.tabmenu')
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
                    @if(request('year'))
                    <?php $year = request('year'); // @if($year==$y) {{ 'selected' }} @endif 
                    ?>
                    @endif
                    <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++)
                            <option value="{{$y}}">{{$y}}</option>
                            @endfor
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

@include('user.KSA_compliance.pdpl.partials.system_evaluation')
@stop
@section('javascript')
@parent
@include('user.KSA_compliance.pdpl.partials.system_scripts')
@stop