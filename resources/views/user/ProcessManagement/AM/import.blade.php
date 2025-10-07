@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.AM.partials.import')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.am.uploadAssetsExcel") }}';
</script>
@include('user.ProcessManagement.AM.partials.scripts')
@stop