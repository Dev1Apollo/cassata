<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="javascript: history.go(-1)" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            @include('user.risk.TPRM.partials.tpra_show_menu')
            <div class="card-body">
                <table class="table table-stripped table-bordered">
                    <tr>
                        <th style="text-align: left !important;">TPRA ID</th>
                        <td><strong>{{ $data['tpra_id'] ?? ''}}</strong></td>
                        <th style="text-align: left !important;">Vendor ID</th>
                        <td><strong>{{ $data['vendor']['vendor_id'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Status</th>
                        <td><strong>{{ $data['status'] ?? ''}}</strong></td>
                        <th style="text-align: left !important;">Approved Date</th>
                        <td><strong>{{ $data['Approve_date'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            <strong>Vendor Details</strong>
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Type</th>
                        <td><strong>{{ $data['vendor']['vendor_category']['vendor_category_name'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Sub Type</th>
                        <td><strong>{{ $data['vendor']['vendor_subcategory']['vendor_subcategory_name'] ?? '' }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Vendor Name</th>
                        <td><strong>{{ $data['vendor']['vendor_name'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Vendor Website</th>
                        <td><strong>{{ $data['vendor']['vendor_website'] ?? '' }}</strong></td>
                    </tr>

                    <tr>
                        <th style="text-align: left !important;">Vendor Criticality</th>
                        <td><strong>{{ $data['vendor']['vendor_criticality'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Review Frequency</th>
                        <td><strong>{{ $data['vendor']['review_frequency'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">NDA Status</th>
                        <td><strong>{{ $data['vendor']['NDA_Status'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Department</th>
                        <td><strong>{{ $data['vendor']['department']['name'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            <strong>Primary Contact Details</strong>
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Contact Person</th>
                        <td><strong>{{ $data['vendor']['vendor_contact_person'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Designation</th>
                        <td><strong>{{ $data['vendor']['vendor_contact_designation'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Contact Number</th>
                        <td><strong>{{ $data['vendor']['vendor_contact_person_number'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Email</th>
                        <td><strong>{{ $data['vendor']['vendor_email'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            <strong>Secondary Contact Details</strong>
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Contact Person</th>
                        <td><strong>{{ $data['vendor']['vendor_alt_contact_person'] ?? "" }}</strong></td>
                        <th style="text-align: left !important;">Designation</th>
                        <td><strong>{{ $data['vendor']['vendor_alt_contact_person_designation'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Contact Number</th>
                        <td><strong>{{ $data['vendor']['vendor_alt_contact_person_number'] ?? '' }}</strong></td>
                        <th style="text-align: left !important;">Email</th>
                        <td><strong>{{ $data['vendor']['vendor_alt_contact_person_email'] ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align: left !important;">Remarks</th>
                        <td colspan="3"><strong>{{ $data['vendor']['remarks'] ?? '' }}</strong></td>
                    </tr>

                </table>

            </div>
        </div>
    </div>
</div>