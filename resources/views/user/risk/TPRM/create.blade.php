@extends('user.layouts.layout')
@section('content')
@include('user.risk.TPRM.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.tprm.store')  }}";
</script>
@include('user.risk.TPRM.partials.scripts')
@stop