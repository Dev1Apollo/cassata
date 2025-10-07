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
    <form action="{{ route('user.risk_assessment.tia.update') }}" method="POST">
        @csrf
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-hover table-bordered table-sm" id="TiaTable">
                <thead class="thead-dark text-center">
                    <tr>
                        <th style="min-width: 150px; background-color: #B784A7; color: white;">Reference Number</th>
                        <th style="min-width: 120px; background-color: #B784A7; color: white;">Date</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Description of Data Transfer</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Recipient Organization</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Data Categories Shared</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Purpose of Sharing</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Notification Procedures</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Destruction Request Procedures</th>
                        <th style="min-width: 200px; background-color: #B784A7; color: white;">Notes</th>
                        <th style="min-width: 100px; background-color: #B784A7; color: white;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(empty($tia_details))
                    @for($i=1;$i<=1;$i++)
                        <?php $ref_no = "TIA-" . date('Y') . "-00" . $i; ?>
                        @include('user.privacy_services.risk_assessment.tia.row')
                        @endfor
                        @else
                        @foreach($tia_details['tia_risk_detail'] as $riskdetail)
                        <?php $ref_no = $riskdetail['reference_number']; ?>
                        @include('user.privacy_services.risk_assessment.tia.row')
                        @endforeach
                        @endif
                        </tbody>
            </table>
            <div class="text-center mt-3">
                <button type="button" class="btn btn-primary" id="addMoreTia">Add Row</button>
                <button type="submit" class="btn btn-success">Save</button>
            </div>
        </div>
    </form>
</div>
@stop
@section('javascript')
@parent
<script>
    // $(document).on('click', '#addMoreTia', function() {
    //     var lastRefNo = $('#TiaTable').closest('table').find('tr:last td:first').find('span').text();
    //     var refArr = lastRefNo.split("-");
    //     var refno = parseInt(refArr[2]) + 1;
    //     refno = refArr[0] + "-" + refArr[1] + "-" + "00" + refno;
    //     var clone = $("#TiaTable tr:last").clone().find('.refNo').val(refno).end().find('.reference-number').text(refno).end().find('textarea').val('').end().find('.selectBox').val('').end().find('.controlType').val('Not Applicable').end().find('.additionalControls').hide().end().find('p').html('').end().find("input[type=date]").val("").end().insertAfter("#TiaTable tr:last");
    // });
</script>
@endsection