@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            @if(in_array('iso_27001_internalaudit_create', $user_permissions))
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.framework.management.iso27001.internalaudit.create") }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add') }}
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@include('user.iso_services.partials.internalaudit.index')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var dataTableUrl = '{{ route("user.iso27001.internalaudit") }}';
</script>
@include('user.iso_services.partials.internalaudit.scripts')
@stop