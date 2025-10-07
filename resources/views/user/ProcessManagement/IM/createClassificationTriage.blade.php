@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.IM.partials.formClassificationTriage')
@stop
@section('javascript')
@parent

@include('user.ProcessManagement.IM.partials.scripts')
@stop