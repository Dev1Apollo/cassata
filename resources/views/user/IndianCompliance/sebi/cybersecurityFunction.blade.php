@extends('user.layouts.modal_layout')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('user.IndianCompliance.sebi.partials.cybersecurityFunction')
@stop
@section('javascript')
@parent
@include('user.IndianCompliance.sebi.partials.scripts')
@stop