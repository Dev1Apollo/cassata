@extends('user.layouts.layout')
@section('content')
@include('user.iso_services.partials.mrr.circular_create_form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.iso27001.mrr.circular_update",$id) }}';
</script>
@include('user.iso_services.partials.mrr.circular_scripts')
@stop