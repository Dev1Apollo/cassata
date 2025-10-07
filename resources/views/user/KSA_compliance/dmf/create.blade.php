@extends('user.layouts.layout')
@section('content')
@include('user.KSA_compliance.dmf.partials.form')
@stop
@section('javascript')
@parent
@include('user.KSA_compliance.dmf.partials.scripts')
@stop