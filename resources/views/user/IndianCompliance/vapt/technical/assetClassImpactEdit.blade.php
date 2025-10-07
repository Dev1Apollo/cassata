@extends('user.layouts.layout')
@section('content')
@include('user.IndianCompliance.vapt.technical.partials.assetClassImpactCreate')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.indian_compliance.technical.assetClassImpactUpdate") }}';
</script>
@include('user.IndianCompliance.vapt.technical.partials.scriptsassetClassImpactList')
@stop