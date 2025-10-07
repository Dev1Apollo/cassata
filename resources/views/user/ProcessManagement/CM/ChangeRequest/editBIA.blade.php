@extends('user.layouts.layout')
@section('content')
@include('user.ProcessManagement.CM.ChangeRequest.partials.formBIA')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.process_management.cm.changeRequestBIAUpdate')  }}";
</script>
@include('user.ProcessManagement.CM.ChangeRequest.partials.scripts_bia')
@stop