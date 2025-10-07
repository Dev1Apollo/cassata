@extends('user.layouts.layout')
@section('content')
    @include('user.departments.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.departments.update", [$department['id']])  }}';
</script>
@include('user.departments.partials.scripts')
@stop