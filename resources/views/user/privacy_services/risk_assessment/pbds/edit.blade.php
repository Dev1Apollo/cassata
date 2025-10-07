@extends('user.layouts.layout')
@section('content')
    @include('user.privacy_services.risk_assessment.pbds.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.risk_assessment.pbd.update", [$pbd['id']])  }}';
</script>
@include('user.privacy_services.risk_assessment.pbds.partials.scripts')
@stop