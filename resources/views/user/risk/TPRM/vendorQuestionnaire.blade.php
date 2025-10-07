@extends('user.layouts.layout')
@section('content')
@include('user.risk.TPRM.partials.formVendorQuestionnaire')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.tprm.vendorQuestionnairesSubmission')  }}";
</script>
@include('user.risk.TPRM.partials.scripts_vendorQuestionnairesSubmission')
@stop