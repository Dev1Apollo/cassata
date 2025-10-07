@extends('user.layouts.layout')
@section('content')
    @include('user.privacy_services.compliance.dsar.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.privacy_services.compliance.dsar.update", [$dsar['id']])  }}';
</script>
@include('user.privacy_services.compliance.dsar.partials.scripts')
@stop