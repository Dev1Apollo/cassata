@extends('user.layouts.layout')
@section('content')
    @include('user.iso_services.partials.internalaudit.formNew')
@stop 
@section('javascript') 
@parent
    <script type="text/javascript">
        var ajaxUrl = '{{ route("user.privacyservices.compliance.internalaudit.update", [$auditData['id']])  }}';
    </script>
    @include('user.iso_services.partials.internalaudit.scripts')
@stop