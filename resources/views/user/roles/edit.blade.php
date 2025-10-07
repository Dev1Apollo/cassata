@extends('user.layouts.layout')
@section('content')
    @include('user.roles.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.roles.update", [$role['id']])  }}';
</script>
@include('user.roles.partials.scripts')
@stop