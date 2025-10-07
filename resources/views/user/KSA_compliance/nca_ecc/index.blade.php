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
        </div>
    </div>
</div>
@include('user.KSA_compliance.nca_ecc.partials.row')
@stop
@section('javascript')
@parent
@include('user.KSA_compliance.nca_ecc.partials.scripts')
@stop