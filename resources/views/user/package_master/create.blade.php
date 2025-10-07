@extends('user.layouts.layout')
@section('content')
@include('user.package_master.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.package_masters.store") }}';
</script>
@include('user.package_master.partials.scripts')
@stop