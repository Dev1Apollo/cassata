@extends('user.layouts.modal_layout')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('user.partials.flash')
@include('user.IndianCompliance.sebi.partials.cyberResilienceGoal')
@stop
@section('javascript')
@parent
@include('user.IndianCompliance.sebi.partials.scripts')
@stop