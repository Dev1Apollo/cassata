@extends('user.layouts.layout')
@section('content')

@include('user.tenants.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.tenants.update", [$tenant["id"]])  }}';
</script>
@include('user.tenants.partials.scripts')
@stop