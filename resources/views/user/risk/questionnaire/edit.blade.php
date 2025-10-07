@extends('user.layouts.layout')
@section('content')
@include('user.risk.questionnaire.partials.form')
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.questionnaires.update", [$questionnaire["id"]])  }}';
</script>
@include('user.risk.questionnaire.partials.scripts')
@stop