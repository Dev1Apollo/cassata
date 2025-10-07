@extends('user.layouts.layout')
@section('content')
@include('user.risk.questionnaire.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = "{{ route('user.questionnaires.store')  }}";
</script>
@include('user.risk.questionnaire.partials.scripts')
@stop