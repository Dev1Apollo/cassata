@extends('user.layouts.layout')
@section('content')
@include('user.privacy_services.risk_assessment.dpia.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.risk_assessment.dpia2.update", [$dpia['id']])  }}';
</script>
@include('user.privacy_services.risk_assessment.dpia.partials.scripts')
@stop