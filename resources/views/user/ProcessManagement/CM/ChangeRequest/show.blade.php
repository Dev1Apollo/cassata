@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.CM.ChangeRequest.partials.show')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.process_management.cm.changeRequestUpdate')  }}";
</script>
@include('user.ProcessManagement.CM.ChangeRequest.partials.scripts')
@stop