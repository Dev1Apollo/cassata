@extends('user.layouts.layout')
@section('content')
    @include('user.documents.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.documents.store") }}';
</script>
@include('user.documents.partials.scripts')
@stop