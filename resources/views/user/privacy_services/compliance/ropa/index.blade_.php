@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>

            </div>
        </div>
    </div>
</div>
<div class="container mt-5">
    <form action="{{ route('user.privacy_services.compliance.ropa.update') }}" method="POST" autocomplete="off">
        @csrf
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-hover table-bordered table-sm" id="RopaTable">
                <thead class="thead-dark text-center">
                    <tr>
                        <th style="min-width: 150px; background-color: #B784A7; color: white;" class="text-center">Record ID</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Activity Name</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Data Controller (Your Organization)</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Data Processor(s) (If Applicable)</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Purpose(s) of Processing</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Categories of Data Subjects</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Personal Data Categories</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Retention Period</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;" class="text-center">Security Measures</th>
                        <th style="min-width: 100px; background-color: #B784A7; color: white;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(empty($ropa_details))
                    @for($i=1;$i<=1;$i++)
                        <?php $record_id = "ROPA-" . date('Y') . "-00" . $i; ?>
                        @include('user.privacy_services.compliance.ropa.row')
                        @endfor
                        @else
                        @foreach($ropa_details['ropa_detail'] as $ropadetail)
                        <?php $record_id = $ropadetail['record_id']; ?>
                        @include('user.privacy_services.compliance.ropa.row')
                        @endforeach
                        @endif
                        </tbody>
            </table>
            <div class="text-center mt-3">
                <button type="button" class="btn btn-primary" id="addMoreRopa">Add Row</button>
                <button type="submit" class="btn btn-success">Save</button>
            </div>
        </div>
    </form>
</div>
@stop
@section('javascript')
@parent
<script>
    $(document).on('click', '#addMoreRopa', function() {
        var lastRefNo = $('#RopaTable').closest('table').find('tr:last td:first').find('span').text();
        var refArr = lastRefNo.split("-");
        var refno = parseInt(refArr[2]) + 1;
        refno = refArr[0] + "-" + refArr[1] + "-" + "00" + refno;
        var clone = $("#RopaTable tr:last").clone().find('.refNo').val(refno).end().find('.reference-number').text(refno).end().find('textarea').val('').end().find('.selectBox').val('').end().find('.controlType').val('Not Applicable').end().find('.additionalControls').hide().end().find('p').html('').end().find("input[type=text]").val("").end().insertAfter("#RopaTable tr:last");
    });
</script>
@endsection
<style>
    .table-responsive {
        max-height: 600px;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #ddd;
        margin-bottom: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .thead-dark th {
        background-color: #343a40;
        color: #fff;
    }

    .table th,
    .table td {
        vertical-align: middle;
        text-align: left;
        padding: 12px;
        white-space: nowrap;
    }

    .btn-primary,
    .btn-success {
        margin-right: 10px;
    }
</style>