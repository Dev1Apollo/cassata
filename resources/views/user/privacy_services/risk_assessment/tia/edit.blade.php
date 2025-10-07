@extends('user.layouts.layout')
@section('content')
@include('user.privacy_services.risk_assessment.tia.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.risk_assessment.tia.update",$tiaRiskDetails["id"]) }}';
</script>
@include('user.privacy_services.risk_assessment.tia.partials.scripts')
@stop