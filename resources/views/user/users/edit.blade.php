@extends('user.layouts.layout')
@section('content')
    @include('user.users.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var ajaxUrl = '{{ route("user.users.update", [$user['id']])  }}';
</script>
@include('user.users.partials.scripts')
@stop