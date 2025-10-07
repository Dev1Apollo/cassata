@extends('user.layouts.layout')
@section('content')
@include('user.risk.TPRM.partials.formVendor')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.tprm.updateVendore')  }}";
</script>
@include('user.risk.TPRM.partials.scripts_vendor')
@stop