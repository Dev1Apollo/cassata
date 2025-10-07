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
            @if(in_array('privacy_services_compliance_internalaudit_create', $user_permissions))
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.privacyservices.compliance.internalaudit.create",["year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add') }}
                    </a>
                    <form action="{{url('/user/privacy-services/compliance/internalaudit')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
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
    var dataTableUrl = '{{ route("user.privacyservices.compliance.internalaudit") }}';
</script>
@include('user.iso_services.partials.internalaudit.scripts')
@stop