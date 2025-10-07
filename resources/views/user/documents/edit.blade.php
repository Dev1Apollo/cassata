@extends('user.layouts.layout')
@section('content')
    @include('user.documents.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.documents.update", [$document['id']])  }}';
</script>
@include('user.documents.partials.scripts')
@stop