@extends('user.layouts.layout')
@section('content')
@include('user.risk.CM.partials.formTask')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.tprm.changeRequestTaskUpdate')  }}";
</script>
@include('user.risk.CM.partials.scripts_task')
@stop