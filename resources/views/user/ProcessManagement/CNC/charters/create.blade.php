@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.CNC.charters.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.charters.store") }}';
</script>
@include('user.ProcessManagement.CNC.charters.partials.scripts')
@stop