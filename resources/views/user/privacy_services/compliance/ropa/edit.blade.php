@extends('user.layouts.layout')
@section('content')
@include('user.privacy_services.compliance.ropa.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.privacy_services.compliance.ropa.update",$ropaDetails["id"]) }}';
</script>
@include('user.privacy_services.compliance.ropa.partials.scripts')
@stop