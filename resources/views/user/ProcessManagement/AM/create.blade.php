@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.AM.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.am.store") }}';
</script>
@include('user.ProcessManagement.AM.partials.scripts')
@stop