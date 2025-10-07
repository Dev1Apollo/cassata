@extends('user.layouts.layout')
@section('content')
@include('user.risk.CM.partials.formBIA')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.tprm.changeRequestBIAUpdate')  }}";
</script>
@include('user.risk.CM.partials.scripts_bia')
@stop