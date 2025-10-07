@extends('user.layouts.layout')
@section('content')
@include('user.IndianCompliance.vapt.technical.partials.formbia')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.indian_compliance.technical.create") }}';
</script>
@include('user.IndianCompliance.vapt.technical.partials.scriptsbia')
@stop