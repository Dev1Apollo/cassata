@extends('user.layouts.layout')
@section('content')
@include('user.KSA_compliance.csf.partials.form')
@stop
@section('javascript')
@parent
@include('user.KSA_compliance.csf.partials.scripts')
@stop