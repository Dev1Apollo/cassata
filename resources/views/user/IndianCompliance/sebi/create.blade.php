@extends('user.layouts.layout')
@section('content')
@include('user.IndianCompliance.sebi.partials.form')
@stop
@section('javascript')
@parent
@include('user.IndianCompliance.sebi.partials.scripts')
@stop