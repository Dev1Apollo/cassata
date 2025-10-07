@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.CNC.charters.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.charters.update", [$charter["id"]])  }}';
</script>
@include('user.ProcessManagement.CNC.charters.partials.scripts')
@stop