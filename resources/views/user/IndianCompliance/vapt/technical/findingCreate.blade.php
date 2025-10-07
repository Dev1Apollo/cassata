@extends('user.layouts.layout')
@section('content')
@include('user.IndianCompliance.vapt.technical.partials.findingform')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.indian_compliance.technical.findingStore')  }}";
</script>
@include('user.IndianCompliance.vapt.technical.partials.scriptsfinding')
@stop