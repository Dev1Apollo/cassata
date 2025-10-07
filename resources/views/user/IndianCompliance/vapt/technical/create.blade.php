@extends('user.layouts.layout')
@section('content')
@include('user.IndianCompliance.vapt.technical.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.indian_compliance.technical.store") }}';
</script>
@include('user.IndianCompliance.vapt.technical.partials.scripts')
@stop