@extends('user.layouts.layout')
@section('content')
@include('user.privacy_services.compliance.ropa.partials.template_from')
@stop
@section('javascript')
@parent
@include('user.privacy_services.compliance.ropa.partials.scripts')
@stop