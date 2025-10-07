@include('user.IndianCompliance.vapt.technical.partials.formbia')
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.indian_compliance.technical.biaStore") }}';
</script>
@include('user.IndianCompliance.vapt.technical.partials.scriptsbia')
@stop