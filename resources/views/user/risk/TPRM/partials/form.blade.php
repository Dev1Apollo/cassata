<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.tprm.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="TPRAForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            @if(isset($user['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-label required">{{ __('Type') }}</div>
                                    <select name="type" id="type" type="text" class="form-control" placeholder="{{ __('Enter Type') }}" value="{{(!empty($user['type'])) ? $user['type'] : '' }}" required>
                                        <option value="">{{ __('Select Vendor') }}</option>
                                        <option value="Existing">{{ __('Existing') }}</option>
                                        <option value="New">{{ __('New') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-6" id="vendor_div" style="display: none;">
                                    <div class="form-label required">{{ __('Vendor') }}</div>
                                    <select name="vendor" id="vendorSelect" type="text" class="form-control" placeholder="{{ __('Enter Type') }}" value="{{(!empty($user['type'])) ? $user['type'] : '' }}" required>
                                        <option value="">{{ __('Select Vendor') }}</option>
                                        @foreach($tprmVendors as $vendor)
                                        <option value="{{ $vendor['id'] }}">{{ $vendor['vendor_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div id="vendorDetails" style="display: none;" class="card p-3">
                            <h5 style="text-align: center;">Vendor Details</h5>
                            <table class="table table-stripped table-bordered">
                                <tr>
                                    <th style="text-align: left !important;">Type</th>
                                    <td><strong><span id="vendorType"></span></strong></td>
                                    <th style="text-align: left !important;">Sub Type</th>
                                    <td><strong><span id="subtype"></span></strong></td>
                                </tr>
                                <tr>
                                    <th style="text-align: left !important;">Vendor Name</th>
                                    <td><strong><span id="VendorName"></span></strong></td>
                                    <th style="text-align: left !important;">Vendor Website</th>
                                    <td><strong><span id="VendorWebsite"></span></strong></td>
                                </tr>

                                <tr>
                                    <th style="text-align: left !important;">Vendor Criticality</th>
                                    <td><strong><span id="VendorCriticality"></span></strong></td>
                                    <th style="text-align: left !important;">Review Frequency</th>
                                    <td><strong><span id="ReviewFrequency"></span></strong></td>
                                </tr>
                                <tr>
                                    <th style="text-align: left !important;">NDA Status</th>
                                    <td><strong><span id="NDAStatus"></span></strong></td>
                                    <th style="text-align: left !important;">Department</th>
                                    <td><strong><span id="Department"></span></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" style="text-align: center;">
                                        <strong>Primary Contact Details</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th style="text-align: left !important;">Contact Person</th>
                                    <td><strong><span id="contactPerson"></span></strong></td>
                                    <th style="text-align: left !important;">Designation</th>
                                    <td><strong><span id="contactDesignation"></span></strong></td>
                                </tr>
                                <tr>
                                    <th style="text-align: left !important;">Contact Number</th>
                                    <td><strong><span id="contactPhone"></span></strong></td>
                                    <th style="text-align: left !important;">Email</th>
                                    <td><strong><span id="contactEmail"></span></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" style="text-align: center;">
                                        <strong>Secondary Contact Details</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th style="text-align: left !important;">Contact Person</th>
                                    <td><strong><span id="secondaryContactPerson"></span></strong></td>
                                    <th style="text-align: left !important;">Designation</th>
                                    <td><strong><span id="secondaryContactDesignation"></span></strong></td>
                                </tr>
                                <tr>
                                    <th style="text-align: left !important;">Contact Number</th>
                                    <td><strong><span id="secondaryContactPhone"></span></strong></td>
                                    <th style="text-align: left !important;">Email</th>
                                    <td><strong><span id="secondaryContactEmail"></span></strong></td>
                                </tr>
                            </table>
                            <!-- <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Type : ') }}
                                        <span id="vendorType"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Sub Type : ') }}
                                        <span id="subtype"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Vendor Name : ') }}
                                        <span id="VendorName"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Vendor Website : ') }}
                                        <span id="VendorWebsite"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Vendor Criticality : ') }}
                                        <span id="VendorCriticality"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Review Frequency : ') }}
                                        <span id="ReviewFrequency"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('NDA Status : ') }}
                                        <span id="NDAStatus"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Department : ') }}
                                        <span id="Department"></span>
                                    </div>
                                </div>
                            </div>
                            <h5 style="text-align: center;">Primary Contact Details</h5>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Contact Person : ') }}
                                        <span id="contactPerson"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Designation : ') }}
                                        <span id="contactDesignation"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Contact Number : ') }}
                                        <span id="contactPhone"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Email : ') }}
                                        <span id="contactEmail"></span>
                                    </div>
                                </div>
                            </div>
                            <h5 style="text-align: center;">Secondary Contact Details</h5>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Secondary Contact Person : ') }}
                                        <span id="secondaryContactPerson"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Designation : ') }}
                                        <span id="secondaryContactDesignation"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Contact Number : ') }}
                                        <span id="secondaryContactPhone"></span>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Email : ') }}
                                        <span id="secondaryContactEmail"></span>
                                    </div>
                                </div>
                            </div>-->


                            <!-- Add more fields if needed -->
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>