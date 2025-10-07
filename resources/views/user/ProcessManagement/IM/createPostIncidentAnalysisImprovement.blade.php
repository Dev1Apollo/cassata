@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.IM.partials.formPostIncidentAnalysisImprovement')
@stop
@section('javascript')
@parent
<script type="text/javascript">
var ajaxUrl = '{{ route("user.am.store") }}';
</script>
@include('user.ProcessManagement.IM.partials.scripts')
@stop