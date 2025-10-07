@extends('user.layouts.layout')
@section('content')
    @include('user.groups.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.groups.update", [$group['id']])  }}';
</script>
@include('user.groups.partials.scripts')
@stop