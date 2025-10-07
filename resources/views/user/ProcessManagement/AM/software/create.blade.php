@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.AM.software.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.software.store") }}';
</script>
@include('user.ProcessManagement.AM.software.partials.scripts')
@stop