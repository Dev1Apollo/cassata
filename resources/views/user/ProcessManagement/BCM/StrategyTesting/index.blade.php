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
            <!-- <div class="col-auto ms-auto d-print-none">
                <h1>Coming Soon</h1>
            </div> -->
        </div>
    </div>
</div>
@include('user.ProcessManagement.BCM.partials.dashboard')
@stop
@section('javascript')
@parent
@include('user.ProcessManagement.BCM.partials.scripts')
@stop