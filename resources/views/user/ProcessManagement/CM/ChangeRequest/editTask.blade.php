@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.CM.ChangeRequest.partials.formTask')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.process_management.cm.changeRequestTaskUpdate')  }}";
</script>
@include('user.ProcessManagement.CM.ChangeRequest.partials.scripts_task')
@stop