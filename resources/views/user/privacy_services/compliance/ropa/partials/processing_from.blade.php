<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Data Protection Contact and Processing Details
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- <a href="#" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a> -->
                    <form action="{{url('/user/privacy-services/compliance/ropa')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if(isset($year) && $year==$y)
                                selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid">
        @include('user.privacy_services.compliance.ropa.partials.tabmenu')
        <form id="dataProtectionForm" method="POST" action="javascript:;" autocomplete="off">
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <!-- Controller/Representative Section -->
                            <h3 class="section-title mb-3">Contact details of the responsible for the organisation</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-label required">Last name</div>
                                    <input type="text" class="form-control" name="controller_last_name" required>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label required">Name</div>
                                    <input type="text" class="form-control" name="controller_name" required>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-label required">Address</div>
                                    <input type="text" class="form-control" name="controller_address" required>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label required">Email address</div>
                                    <input type="email" class="form-control" name="controller_email" required>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">Zip code</div>
                                    <input type="text" class="form-control" name="controller_zip" required>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">Town</div>
                                    <input type="text" class="form-control" name="controller_town" required>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Phone number</div>
                                    <input type="tel" class="form-control" name="controller_phone">
                                </div>
                            </div>

                            <!-- Representative Section -->
                            <h3 class="section-title mt-4 mb-3">Contact details of the representative</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-label">Last name</div>
                                    <input type="text" class="form-control" name="representative_last_name">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Name</div>
                                    <input type="text" class="form-control" name="representative_name">
                                </div>
                                <div class="col-md-12">
                                    <div class="form-label">Address</div>
                                    <input type="text" class="form-control" name="representative_address">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Email address</div>
                                    <input type="email" class="form-control" name="representative_email">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">Zip code</div>
                                    <input type="text" class="form-control" name="representative_zip">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">Town</div>
                                    <input type="text" class="form-control" name="representative_town">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Phone number</div>
                                    <input type="tel" class="form-control" name="representative_phone">
                                </div>
                            </div>

                            <!-- DPO Section -->
                            <h3 class="section-title mt-4 mb-3">Contact details of the Data Protection Officer (DPO)
                            </h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-label">Last name</div>
                                    <input type="text" class="form-control" name="dpo_last_name">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Name</div>
                                    <input type="text" class="form-control" name="dpo_name">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Organisation (if external DPO)</div>
                                    <input type="text" class="form-control" name="dpo_organization">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-label">Address</div>
                                    <input type="text" class="form-control" name="dpo_address">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">Zip code</div>
                                    <input type="text" class="form-control" name="dpo_zip">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">Town</div>
                                    <input type="text" class="form-control" name="dpo_town">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">Phone number</div>
                                    <input type="tel" class="form-control" name="dpo_phone">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">Email address</div>
                                    <input type="email" class="form-control" name="dpo_email">
                                </div>
                            </div>

                            <!-- Processing Details Section -->
                            <h3 class="section-title mt-4 mb-3">Processing details</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-label required">Name of the processing operation</div>
                                    <input type="text" class="form-control" name="processing_name" required>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">N° / REF</div>
                                    <input type="text" class="form-control" name="processing_ref">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">Date of creation of the record form</div>
                                    <input type="date" class="form-control" name="creation_date" required
                                        onclick="this.showPicker()">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">Last update of the record form</div>
                                    <input type="date" class="form-control" name="update_date" required
                                        onclick="this.showPicker()">
                                </div>
                                <div class="col-md-9">
                                    <div class="form-label required">Purpose of the data processing</div>
                                    <textarea class="form-control" name="processing_purpose" rows="2"
                                        required></textarea>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-label required">Special categories of personal data?</div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="special_data"
                                            id="specialDataYes" value="yes">
                                        <label class="form-check-label" for="specialDataYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="special_data"
                                            id="specialDataNo" value="no" checked>
                                        <label class="form-check-label" for="specialDataNo">No</label>
                                    </div>
                                </div>
                            </div>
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

<style>
.section-title {
    font-weight: 600;
    /* color: #206bc4; */
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e1e1e1;
}

.form-label.required:after {
    content: " *";
    color: #d63939;
}
</style>