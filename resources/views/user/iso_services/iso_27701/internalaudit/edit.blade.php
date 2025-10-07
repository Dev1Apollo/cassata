@extends('user.layouts.layout')
@section('content')
    @include('user.iso_services.partials.internalaudit.form')
@stop 
@section('javascript') 
@parent
    <script type="text/javascript">
        var ajaxUrl = '{{ route("user.iso27701.internalaudit.update", [$auditData['id']])  }}';
    </script>
    @include('user.iso_services.partials.internalaudit.scripts')
@stop