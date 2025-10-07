@extends('user.layouts.layout')
@section('content')

@include('user.risk.TPRM.partials.showVendor')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.process_management.cm.changeRequestUpdate')  }}";
</script>
@include('user.risk.TPRM.partials.scripts_vendor')
@stop