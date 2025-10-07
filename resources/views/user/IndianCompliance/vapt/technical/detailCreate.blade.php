@extends('user.layouts.layout')
@section('content')
@include('user.IndianCompliance.vapt.technical.partials.newform')
@stop
@section('javascript')
@parent
@include('user.IndianCompliance.vapt.technical.partials.scriptsdetail')
@stop