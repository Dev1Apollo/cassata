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
<div class="container-fluid mt-5">
    <form action="{{ route('user.privacy_services.compliance.dsar.update') }}" method="POST" autocomplete="off">
        @csrf
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-hover table-bordered table-sm" id="DsarTable">
                <thead class="thead-dark text-center">
                    <tr>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Reference Number</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Date Received</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Department</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Assigned to</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Data Subject</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Request Type</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Status</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Response Sent</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">Additional Notes</th>
                        <th style="background-color: rgb(183, 132, 167); color: white; width: 240.333px;">GRC/DPO Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @if(empty($dsar_details))
                    @for($i=1;$i<=1;$i++)
                        <?php $record_id = "DSAR-" . date('Y') . "-00" . $i; ?>
                        @include('user.privacy_services.compliance.dsar.row')
                        @endfor
                        @else
                        @foreach($dsar_details['dsar_detail'] as $dsardetail)
                        <?php $record_id = $dsardetail['record_id']; ?>
                        @include('user.privacy_services.compliance.dsar.row')
                        @endforeach
                        @endif
                        </tbody>
            </table>
            <div class="text-center mt-3">
                <button type="button" class="btn btn-primary" id="addMoreDsar">Add Row</button>
                <button type="submit" class="btn btn-success">Save</button>
            </div>
        </div>
    </form>
</div>
@stop
@section('javascript')
@parent
<script>
    $(document).on('click', '#addMoreDsar', function() {
        var lastRefNo = $('#DsarTable').closest('table').find('tr:last td:first').find('span').text();
        var refArr = lastRefNo.split("-");
        var refno = parseInt(refArr[2]) + 1;
        refno = refArr[0] + "-" + refArr[1] + "-" + "00" + refno;
        var clone = $("#DsarTable tr:last").clone().find('.refNo').val(refno).end().find('.reference-number').text(refno).end().find('textarea').val('').end().find('.selectBox').val('').end().find('.controlType').val('Not Applicable').end().find('.additionalControls').hide().end().find('p').html('').end().find("input[type=text]").val("").end().insertAfter("#DsarTable tr:last");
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