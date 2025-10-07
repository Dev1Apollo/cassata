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
        </div>
    </div>
</div>
@include('user.tenants.partials.tenantChangePassword')
@stop
@section('javascript')
@parent
@include('user.tenants.partials.scripts')
@stop