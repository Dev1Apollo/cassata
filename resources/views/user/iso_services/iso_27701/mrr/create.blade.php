@extends('user.layouts.layout')
@section('content')
    @include('user.iso_services.partials.mrr.form')
@stop 
@section('javascript') 
@parent
    <script type="text/javascript">
        var ajaxUrl = '{{ route("user.iso27701.mrr.store") }}';
    </script>
    @include('user.iso_services.partials.mrr.scripts')
@stop