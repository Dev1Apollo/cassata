@extends('user.layouts.layout')
@section('content')
    @include('user.iso_services.partials.mrr.form')
@stop 
@section('javascript') 
@parent
    <script type="text/javascript">
        var ajaxUrl = '{{ route("user.iso22301.mrr.store") }}';
    </script>
    @include('user.iso_services.partials.mrr.scripts')
@stop