@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.AM.hardware.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.hardware.update" ,[$hardware["id"]]) }}';
</script>
@include('user.ProcessManagement.AM.hardware.partials.scripts')
@stop