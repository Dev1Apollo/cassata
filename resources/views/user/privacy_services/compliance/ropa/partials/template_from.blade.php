<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- <a href="#" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a> -->

                    <a href="#" onclick="history.back()" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                    <!-- <form action="{{url('/user/privacy-services/compliance/ropa')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if(isset($year) && $year==$y)
                                selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form> -->

                </div>
            </div>
        </div>
    </div>
</div>
<style>
.required-field {
    border-left: 3px solid #dc3545 !important;
}
</style>
<div class="page-body">
    <div class="container-fluid">
        <!-- <div class="alert alert-info">
            <strong>Note:</strong> This tab is a template of an operational form to be reproduced, adapted and completed
            according to your activity for each processing operation.
        </div> -->

        <form id="ropaTemplateForm" method="POST" action="javascript:;" autocomplete="off">
            <input type="hidden" class="form-control" id="ropa_id" value="{{ $ropaDetails['ropa_id'] ?? '' }}"
                name="ropa_id">
            <input type="hidden" class="form-control" id="ropa_detail_id" value="{{ $ropaDetails['id'] ?? '' }}"
                name="ropa_detail_id">
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <!-- Processing Operation Section -->
                            <h3 class="section-title mb-3">Description of the processing operation</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-label required">Process Name</div>
                                    <input type="text" class="form-control" id="processing_name"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        value="{{ $ropaDetails['process_name'] ?? '' }}" readonly name="processing_name"
                                        required>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">ROPA Number</div>
                                    <input type="text" value="{{ $ropaDetails['record_id'] ?? '' }}" readonly
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        class="form-control" name="processing_ref">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">ROPA Creation Date</div>
                                    <input type="date" value="{{ $ropaDetails['date'] ?? '' }}" class="form-control"
                                        name="creation_date" readonly
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        required onclick="this.showPicker()">
                                </div>

                                <div class="col-md-3">
                                    <div class="form-label required">Update of the processing</div>
                                    <input type="date"
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        value="{{ $SubmitData['ropaTemplate']['update_date'] ?? date('Y-m-d') }}"
                                        class="form-control" name="update_date" required onclick="this.showPicker()">
                                </div>
                            </div>

                            <!-- Stakeholders Section -->
                            <h3 class="section-title mt-4 mb-3">Stakeholders</h3>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="stakeholders-table">
                                    <thead>
                                        <tr>
                                            <th>ROLES INVOLVED</th>
                                            <th>APPLICABLE</th>
                                            <th>NAME OF ORGANIZATION</th>
                                            <th>CORRESPONDENCE DETAILS</th>
                                            <th>DPO CONTACT DETAILS</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $iCounter = 0; ?>
                                        @if(empty($SubmitData['ropaStakeholder']))
                                        <!-- Predefined stakeholder rows -->
                                        <tr>
                                            <td>Data Controller
                                                <input type="hidden" class="form-control" name="stakeholders[0][role]"
                                                    value="Data Controller">
                                            </td>
                                            <td>
                                                <select class="form-control" name="stakeholders[0][applicable]"
                                                    required>
                                                    <option value="">Please select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[0][name_of_company]"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[0][location_country]"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[0][correspondence_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[0][correspondence_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[0][correspondence_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[0][dpo_contact_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[0][dpo_contact_email]" placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[0][dpo_contact_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>Data Processor
                                                <input type="hidden" class="form-control" name="stakeholders[1][role]"
                                                    value="Data Processor">
                                            </td>
                                            <td>
                                                <select class="form-control" name="stakeholders[1][applicable]"
                                                    required>
                                                    <option value="">Please select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[1][name_of_company]"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[1][location_country]"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[1][correspondence_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[1][correspondence_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[1][correspondence_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[1][dpo_contact_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[1][dpo_contact_email]" placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[1][dpo_contact_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>Joint Data Controller
                                                <input type="hidden" class="form-control" name="stakeholders[2][role]"
                                                    value="Joint Data Controller">
                                            </td>
                                            <td>
                                                <select class="form-control" name="stakeholders[2][applicable]"
                                                    required>
                                                    <option value="">Please select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[2][name_of_company]"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[2][location_country]"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[2][correspondence_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[2][correspondence_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[2][correspondence_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[2][dpo_contact_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[2][dpo_contact_email]" placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[2][dpo_contact_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>Regulatory Body
                                                [Supervisory Authority]
                                                <input type="hidden" class="form-control" name="stakeholders[3][role]"
                                                    value="Regulatory Body [Supervisory Authority]">
                                            </td>
                                            <td>
                                                <select class="form-control" name="stakeholders[3][applicable]"
                                                    required>
                                                    <option value="">Please select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[3][name_of_company]"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[3][location_country]"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[3][correspondence_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[3][correspondence_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[3][correspondence_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[3][dpo_contact_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[3][dpo_contact_email]" placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[3][dpo_contact_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Legal Representative
                                                <input type="hidden" class="form-control" name="stakeholders[4][role]"
                                                    value="Legal Representative">
                                            </td>
                                            <td>
                                                <select class="form-control" name="stakeholders[4][applicable]"
                                                    required>
                                                    <option value="">Please select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[4][name_of_company]"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[4][location_country]"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[4][correspondence_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[4][correspondence_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[4][correspondence_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[4][dpo_contact_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[4][dpo_contact_email]" placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[4][dpo_contact_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td></td>
                                        </tr>
                                        @else
                                        @foreach($SubmitData['ropaStakeholder'] as $ropaStakeholder)
                                        <tr>
                                            <td>
                                                Legal Representative
                                                <input type="hidden" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][role]"
                                                    value="{{ $ropaStakeholder['role'] }}">
                                            </td>
                                            <td>
                                                <select class="form-control"
                                                    name="stakeholders[{{$iCounter}}][applicable]" required>
                                                    <option value="">Please select</option>
                                                    <option value="Yes" @if($ropaStakeholder['applicable']=='Yes' )
                                                        {{ 'selected' }} @endif>Yes</option>
                                                    <option value="No" @if($ropaStakeholder['applicable']=='No' )
                                                        {{ 'selected' }} @endif>No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][name_of_company]"
                                                    value="{{ $ropaStakeholder['name_of_company'] }}"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][location_country]"
                                                    value="{{ $ropaStakeholder['location_country'] }}"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][correspondence_postal_address]"
                                                    value="{{ $ropaStakeholder['correspondence_postal_address'] }}"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][correspondence_email]"
                                                    value="{{ $ropaStakeholder['correspondence_email'] }}"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][correspondence_phone_fax]"
                                                    value="{{ $ropaStakeholder['correspondence_phone_fax'] }}"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][dpo_contact_postal_address]"
                                                    value="{{ $ropaStakeholder['dpo_contact_postal_address'] }}"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][dpo_contact_email]"
                                                    value="{{ $ropaStakeholder['dpo_contact_email'] }}"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$iCounter}}][dpo_contact_phone_fax]"
                                                    value="{{ $ropaStakeholder['dpo_contact_phone_fax'] }}"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td></td>
                                        </tr>
                                        <?php $iCounter++; ?>
                                        @endforeach
                                        @endif
                                        <?php $i = $iCounter != 0 ? $iCounter : 5; ?>
                                        <tr class="template-row" style="display: none;">
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][role]" placeholder="Enter Role">
                                            </td>
                                            <td>
                                                <select class="form-control" name="stakeholders[{{$i}}][applicable]">
                                                    <option value="">Please select</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][name_of_company]"
                                                    placeholder="Enter Name of Company">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][location_country]"
                                                    placeholder="Enter Location - Country">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][correspondence_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[{{$i}}][correspondence_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][correspondence_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][dpo_contact_postal_address]"
                                                    placeholder="Enter Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    name="stakeholders[{{$i}}][dpo_contact_email]"
                                                    placeholder="Enter Email">
                                                <br />
                                                <input type="text" class="form-control"
                                                    name="stakeholders[{{$i}}][dpo_contact_phone_fax]"
                                                    placeholder="Enter Phone Number / Fax">
                                            </td>
                                            <td>
                                                <button type="button"
                                                    class="btn btn-danger btn-sm remove-stakeholder">Remove</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br />
                                <button
                                    {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                    type="button" id="add-stakeholder" class="btn btn-sm btn-primary">Add
                                    More</button>
                            </div>


                            <!-- Purposes Section -->
                            <h3 class="section-title mt-4 mb-3">Purpose(s) of the data processing</h3>
                            <div class="row g-3" id="purposes-container">
                                @if(empty($SubmitData['ropaPurpose']))
                                <!-- Main Purpose (required) -->
                                <div class="col-md-12 purpose-row">
                                    <div class="form-label required">Main purpose</div>
                                    <textarea class="form-control" name="purposes[0][text]" rows="2"
                                        required></textarea>
                                    <input type="hidden" name="purposes[0][type]" value="main">
                                </div>

                                <!-- Sub-purposes (dynamic) -->
                                <div class="col-md-12 purpose-row">
                                    <div class="form-label">Sub-purpose 1</div>
                                    <div class="d-flex">
                                        <textarea class="form-control" name="purposes[1][text]" rows="2"></textarea>
                                        <input type="hidden" name="purposes[1][type]" value="sub">
                                        <button type="button" class="btn btn-danger ms-2 remove-purpose"
                                            style="height: fit-content;">Remove</button>
                                    </div>
                                </div>
                                @else
                                <?php $kCounter = 0; ?>
                                @foreach($SubmitData['ropaPurpose'] as $ropaPurpose)
                                <!-- Main Purpose (required) -->
                                @if($kCounter == 0)
                                <div class="col-md-12 purpose-row">
                                    <div class="form-label required">Main purpose</div>
                                    <textarea class="form-control" name="purposes[0][text]" rows="2"
                                        required>{{ $ropaPurpose['text'] }}</textarea>
                                    <input type="hidden" name="purposes[0][type]" value="main">
                                </div>
                                @else

                                <!-- Sub-purposes (dynamic) -->
                                <div class="col-md-12 purpose-row">
                                    <div class="form-label">Sub-purpose {{ $kCounter }}</div>
                                    <div class="d-flex">
                                        <textarea class="form-control" name="purposes[{{$kCounter}}][text]"
                                            rows="2">{{ $ropaPurpose['text'] }}</textarea>
                                        <input type="hidden" name="purposes[{{$kCounter}}][type]" value="sub">
                                        <button type="button" class="btn btn-danger ms-2 remove-purpose"
                                            style="height: fit-content;">Remove</button>
                                    </div>
                                </div>
                                @endif
                                <?php $kCounter++; ?>
                                @endforeach
                                @endif
                            </div>

                            <button
                                {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                type="button" id="add-purpose" class="btn btn-sm btn-primary mt-3">Add More
                            </button>

                            <!-- Toggle Button -->
                            <?php 
                            $isSpecialCategories = "";
                            $showSection = false;

                            if (!empty($SubmitData['ropaSpecialCategory'])) {
                                if ($SubmitData['ropaTemplate']['isSpecialCategories'] == 1) {
                                    $isSpecialCategories = "checked";
                                    $showSection = true;
                                }
                            }
                            ?>
                            <div class="row g-0 mt-3 mb-3 align-items-center">
                                <div class="col-md-6">
                                    <div class="form-check form-switch d-flex align-items-center">
                                        <input class="form-check-input" type="checkbox" name="isSpecialCategories"
                                            id="specialCategoriesToggle" {{ $isSpecialCategories }}>
                                        <label class="form-check-label" for="specialCategoriesToggle">
                                            <span class="fw-medium">Show Special Categories</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="specialCategoriesSection" style="display: {{ $showSection ? 'block' : 'none' }};">
                                <!-- Special Categories Section -->
                                <h3 class="section-title mt-4 mb-3">Special categories of personal data</h3>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Proccessed</th>
                                                <th>Description</th>
                                                <th>Justification</th>
                                            </tr>
                                        </thead>
                                        @if(empty($SubmitData['ropaSpecialCategory']))
                                        <tbody>

                                            <tr>
                                                <td>Data revealing racial or ethnic origin</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="ethnic_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="ethnic_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="ethnic_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Data revealing political opinions</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="political_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="political_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="political_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Data revealing religious or philosophical beliefs</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="religious_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="religious_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="religious_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Data revealing trade union membership</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="union_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="union_data_description"></td>
                                                <td><input type="text" class="form-control"
                                                        name="union_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Genetic data</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="genetic_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="genetic_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="genetic_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Biometric data</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="biometric_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="biometric_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="biometric_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Data concerning health</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="health_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="health_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="health_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Data concerning sex life or sexual orientation</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="sexuality_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="sexuality_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="sexuality_data_justification">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Data relating to criminal convictions</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="criminal_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="criminal_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        name="criminal_data_justification">
                                                </td>
                                            </tr>
                                        </tbody>
                                        @else
                                        @foreach($SubmitData['ropaSpecialCategory'] as $category)
                                        <tbody>
                                            @if($category['category'] == "ethnic_data")

                                            <tr>
                                                <td>Data revealing racial or ethnic origin</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="ethnic_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="ethnic_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="ethnic_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "political_data")
                                            <tr>
                                                <td>Data revealing political opinions</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="political_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="political_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="political_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "religious_data")
                                            <tr>
                                                <td>Data revealing religious or philosophical beliefs</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="religious_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="religious_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="religious_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "union_data")
                                            <tr>
                                                <td>Data revealing trade union membership</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="union_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="union_data_description"></td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="union_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "genetic_data")
                                            <tr>
                                                <td>Genetic data</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="genetic_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="genetic_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="genetic_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "biometric_data")
                                            <tr>
                                                <td>Biometric data</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="biometric_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="biometric_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="biometric_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "health_data")
                                            <tr>
                                                <td>Data concerning health</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="health_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="health_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="health_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "sexuality_data")
                                            <tr>
                                                <td>Data concerning sex life or sexual orientation</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="sexuality_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="sexuality_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="sexuality_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                            @if($category['category'] == "criminal_data")
                                            <tr>
                                                <td>Data relating to criminal convictions</td>
                                                <td>
                                                    <select type="text" class="form-control"
                                                        name="criminal_data_proccessed">
                                                        <option value="">Please select</option>
                                                        <option value="Yes" @if($category['processed']=="Yes" )
                                                            {{ 'selected' }} @endif>Yes</option>
                                                        <option value="No" @if($category['processed']=="No" )
                                                            {{ 'selected' }} @endif>No</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['description'] ?? '' }}"
                                                        name="criminal_data_description">
                                                </td>
                                                <td><input type="text" class="form-control"
                                                        value="{{ $category['justification'] ?? '' }}"
                                                        name="criminal_data_justification">
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                        @endforeach
                                        @endif
                                    </table>
                                </div>
                            </div>


                            <!-- Recipients Section -->
                            <h3 class="section-title mt-4 mb-3">Recipients</h3>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="recipients-table">
                                    <thead>
                                        <tr>
                                            <th>Recipient Name</th>
                                            <th>Type of recipient</th>
                                            <th>Recipient Contact Details</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(empty($SubmitData['ropaRecipient']))
                                        <tr class="recipient-row">
                                            <td>
                                                <input type="text" class="form-control" name="recipients[0][name]"
                                                    placeholder="Enter recipient name">
                                            </td>
                                            <td>
                                                <select class="form-select" name="recipients[0][type]" required>
                                                    <option value="">Please Select</option>
                                                    @foreach($ropaRecipientType as $type)
                                                    <option value="{{ $type['name'] }}">{{ $type['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="recipients[0][postal_address]" placeholder="Postal Address">
                                                <br />
                                                <input type="email" class="form-control" name="recipients[0][email]"
                                                    placeholder="Email">
                                                <br />
                                                <input type="tel" class="form-control" name="recipients[0][phone]"
                                                    placeholder="Phone/Fax">
                                            </td>
                                            <td></td> <!-- Empty cell for first row -->
                                        </tr>
                                        @else
                                        <?php $rCounter = 0;?>
                                        @foreach($SubmitData['ropaRecipient'] as $ropaRecipient)
                                        <tr class="recipient-row">
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="recipients[{{$rCounter}}][name]"
                                                    value="{{ $ropaRecipient['name'] ?? '' }}"
                                                    placeholder="Enter recipient name">
                                            </td>
                                            <td>
                                                <select class="form-select" name="recipients[{{$rCounter}}][type]"
                                                    required>
                                                    <option value="">Please Select</option>
                                                    @foreach($ropaRecipientType as $type)
                                                    <option value="{{ $type['name'] }}"
                                                        @if($ropaRecipient['type']==$type['name']) {{ 'selected' }}
                                                        @endif>{{ $type['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="recipients[{{$rCounter}}][postal_address]"
                                                    value="{{ $ropaRecipient['postal_address'] ?? '' }}"
                                                    placeholder="Postal Address">
                                                <br />
                                                <input type="email" class="form-control"
                                                    value="{{ $ropaRecipient['email'] ?? '' }}"
                                                    name="recipients[{{$rCounter}}][email]" placeholder="Email">
                                                <br />
                                                <input type="tel" class="form-control"
                                                    value="{{ $ropaRecipient['phone'] ?? '' }}"
                                                    name="recipients[{{$rCounter}}][phone]" placeholder="Phone/Fax">
                                            </td>
                                            <td></td> <!-- Empty cell for first row -->
                                        </tr>
                                        <?php $rCounter++;?>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                                <br />
                                <button
                                    {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                    type="button" id="add-recipient" class="btn btn-sm btn-primary">Add
                                    More</button>
                            </div>


                            <!-- Security Measures Section -->
                            <h3 class="section-title mt-4 mb-3">Security measures</h3>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="security-measures-table">
                                    <thead>
                                        <tr>
                                            <th>Security measure</th>
                                            <th>Status</th>
                                            <th>Type of security measure</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(empty($SubmitData['ropaSecurityMeasure']))
                                        <tr class="security-measure-row">
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="security_measures[0][security_measure]">
                                            </td>
                                            <td>
                                                <select class="form-select" name="security_measures[0][status]">
                                                    <option value="">Please Select</option>
                                                    <option value="Planned">Planned</option>
                                                    <option value="Implemented">Implemented</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select" name="security_measures[0][type]">
                                                    <option value="">Please Select</option>
                                                    @foreach($ropaSecurityMeasureType as $type)
                                                    <option value="{{ $type['name'] }}">{{ $type['name'] }}</option>
                                                    @endforeach
                                                    <!-- <option value="Traceability measures">Traceability measures</option>
                                                    <option value="Software protection measures">Software protection
                                                        measures</option>
                                                    <option value="Data backup">Data backup</option>
                                                    <option value="Data encryption">Data encryption</option>
                                                    <option value="User access control">User access control</option>
                                                    <option value="Control of processors">Control of processors</option>
                                                    <option value="Other measures">Other measures</option> -->
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    name="security_measures[0][description]">
                                            </td>
                                            <td></td> <!-- Empty cell for first row -->
                                        </tr>
                                        @else
                                        <?php $vCounter = 0; ?>
                                        @foreach($SubmitData['ropaSecurityMeasure'] as $ropaSecurityMeasure)
                                        <tr class="security-measure-row">
                                            <td>
                                                <input type="text" class="form-control"
                                                    value="{{ $ropaSecurityMeasure['security_measure'] ?? '' }}"
                                                    name="security_measures[{{$vCounter}}][security_measure]">
                                            </td>
                                            <td>
                                                <select class="form-select"
                                                    name="security_measures[{{$vCounter}}][status]">
                                                    <option value="">Please Select</option>
                                                    <option value="Planned" @if(isset($ropaSecurityMeasure['status']) &&
                                                        $ropaSecurityMeasure['status']=='Planned' ) {{ 'selected' }}
                                                        @endif>Planned</option>
                                                    <option value="Implemented"
                                                        @if(isset($ropaSecurityMeasure['status']) &&
                                                        $ropaSecurityMeasure['status']=='Implemented' ) {{ 'selected' }}
                                                        @endif>Implemented</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select"
                                                    name="security_measures[{{$vCounter}}][type]">
                                                    <option value="">Please Select</option>
                                                    @foreach($ropaSecurityMeasureType as $type)
                                                    <option value="{{ $type['name'] }}"
                                                        @if(isset($ropaSecurityMeasure['type']) &&
                                                        $ropaSecurityMeasure['type']==$type['name']) {{ 'selected' }}
                                                        @endif>{{ $type['name'] }}</option>
                                                    @endforeach

                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    value="{{ $ropaSecurityMeasure['description'] ?? '' }}"
                                                    name="security_measures[{{$vCounter}}][description]">
                                            </td>
                                            <td></td> <!-- Empty cell for first row -->
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                                <br />
                                <button
                                    {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                    type="button" id="add-security-measure" class="btn btn-sm btn-primary">Add
                                    More</button>
                            </div>
                            <?php $isChecked = "" ?>
                            @if(empty($SubmitData['ropaSpecialCategory']))
                            @else
                            @if($SubmitData['ropaTemplate']['is_ropa_transfers'] == 1)
                            <?php $isChecked = "checked" ?>
                            @endif
                            @endif
                            <div class="row g-0 mt-3 mb-3 align-items-center">
                                <div class="col-md-6">
                                    <div class="form-check form-switch d-flex align-items-center">
                                        <input class="form-check-input me-2" type="checkbox" id="transfersToggle"
                                            name="is_ropa_transfers" {{$isChecked }} onclick="toggleTransfersSection()">
                                        <label class="form-check-label" for="transfersToggle">
                                            <span class="fw-medium">Include Transfers to Third Countries/International
                                                Organisations</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Transfers Section -->
                            <div id="transfersSection" style="display: none;">
                                <h3 class="section-title mt-4 mb-3">Transfers to third countries or international
                                    organisations</h3>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="transfers-table">
                                        <thead>
                                            <tr>
                                                <th>Recipient organisation</th>
                                                <th>Recipient Contact Details</th>
                                                <th>Country</th>
                                                <th>Type of guarantees</th>
                                                <th>TIA Status</th>
                                                <th>Link To TIA</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(empty($SubmitData['ropaTransfer']))
                                            <tr class="transfer-row">
                                                <td>
                                                    <input type="text" class="form-control"
                                                        name="transfers[0][organisation]"
                                                        placeholder="Enter organisation name">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control"
                                                        name="transfers[0][postal_address]"
                                                        placeholder="Postal Address">
                                                    <br />
                                                    <input type="email" class="form-control" name="transfers[0][email]"
                                                        placeholder="Email">
                                                    <br />
                                                    <input type="tel" class="form-control" name="transfers[0][phone]"
                                                        placeholder="Phone/Fax">
                                                </td>
                                                <td>
                                                    <select class="form-select" name="transfers[0][country]">
                                                        <option value="">Please Select</option>

                                                        @foreach($RopaCountries as $Countries)
                                                        <option value="{{ $Countries['country_name'] }}">
                                                            {{ $Countries['country_name'] }}</option>
                                                        @endforeach
                                                        <!-- <option value="Argentina">Argentina</option> -->
                                                        <!-- Add all other countries here -->
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select" name="transfers[0][guarantee]">
                                                        <option value="">Please Select</option>
                                                        @foreach($guarantees as $guarantee)
                                                        <option value="{{ $guarantee['value'] }}">
                                                            {{ $guarantee['value'] }}</option>
                                                        @endforeach
                                                        <!-- <option value="SCC">Standard contractual clauses (SCC)</option>
                                                        <option value="BCR">Binding corporate rules (BCR)</option>
                                                        <option value="adequate_country">Country providing an adequate
                                                            level
                                                            of protection</option>
                                                        <option value="privacy_shield">Privacy Shield</option>
                                                        <option value="code_of_conduct">Code of conduct</option>
                                                        <option value="certification">Certification</option>
                                                        <option value="derogations">Derogations (Article 49)</option> -->
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select" name="transfers[0][tia_status]">
                                                        <option value="">Please Select</option>
                                                        @foreach($tia_status as $status)
                                                        <option value="{{ $status['value'] }}">{{ $status['value'] }}
                                                        </option>
                                                        @endforeach
                                                        <!-- <option value="Not Applicable">Not Applicable</option>
                                                        <option value="Approved">Approved</option>
                                                        <option value="In-Progress">In-Progress</option>
                                                        <option value="Rejected">Rejected</option> -->
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select" name="transfers[0][tia_link]">
                                                        <option value="">Please Select</option>
                                                        @foreach($tiaRiskDetail as $Detail)
                                                        <option value="{{ $Detail['id'] }}">
                                                            {{ $Detail['reference_number'] }}
                                                        </option>
                                                        @endforeach
                                                        <!-- <option value="Not Applicable">Not Applicable</option>
                                                        <option value="Approved">Approved</option>
                                                        <option value="In-Progress">In-Progress</option>
                                                        <option value="Rejected">Rejected</option> -->
                                                    </select>

                                                    <!-- <input type="url" class="form-control" name="transfers[0][tia_link]"
                                                        placeholder="Enter URL"> -->
                                                </td>
                                                <td></td>
                                            </tr>
                                            @else
                                            <?php $pCounter = 0;?>
                                            @foreach($SubmitData['ropaTransfer'] as $ropaTransfer)
                                            <tr class="transfer-row">
                                                <td>
                                                    <input type="text" class="form-control"
                                                        name="transfers[{{$pCounter}}][organisation]"
                                                        value="{{ $ropaTransfer['organisation'] ?? '' }}"
                                                        placeholder="Enter organisation name">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control"
                                                        name="transfers[{{$pCounter}}][postal_address]"
                                                        value="{{ $ropaTransfer['postal_address'] ?? '' }}"
                                                        placeholder="Postal Address">
                                                    <br />
                                                    <input type="email" class="form-control"
                                                        name="transfers[{{$pCounter}}][email]"
                                                        value="{{ $ropaTransfer['email'] ?? '' }}" placeholder="Email">
                                                    <br />
                                                    <input type="tel" class="form-control"
                                                        value="{{ $ropaTransfer['phone'] ?? '' }}"
                                                        name="transfers[{{$pCounter}}][phone]" placeholder="Phone/Fax">
                                                </td>
                                                <td>
                                                    <select class="form-select"
                                                        name="transfers[{{$pCounter}}][country]">
                                                        <option value="">Please Select</option>

                                                        @foreach($RopaCountries as $Countries)
                                                        <option value="{{ $Countries['country_name'] }}"
                                                            @if($ropaTransfer['country']==$Countries['country_name'])
                                                            {{ 'selected' }} @endif>
                                                            {{ $Countries['country_name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select"
                                                        name="transfers[{{$pCounter}}][guarantee]">
                                                        <option value="">Please Select</option>
                                                        @foreach($guarantees as $guarantee)
                                                        <option value="{{ $guarantee['value'] }}"
                                                            @if($ropaTransfer['guarantee']==$guarantee['value'])
                                                            {{ 'selected' }} @endif>
                                                            {{ $guarantee['value'] }}</option>
                                                        @endforeach

                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select"
                                                        name="transfers[{{$pCounter}}][tia_status]">
                                                        <option value="">Please Select</option>
                                                        @foreach($tia_status as $status)
                                                        <option value="{{ $status['value'] }}"
                                                            @if($ropaTransfer['tia_status']==$status['value'])
                                                            {{ 'selected' }} @endif>{{ $status['value'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select"
                                                        name="transfers[{{$pCounter}}][tia_link]">
                                                        <option value="">Please Select</option>
                                                        @foreach($tiaRiskDetail as $Detail)
                                                        <option value="{{ $Detail['id'] }}"
                                                            @if($ropaTransfer['tia_link_id']==$Detail['id'])
                                                            {{ 'selected' }} @endif>
                                                            {{ $Detail['reference_number'] }}
                                                        </option>
                                                        @endforeach

                                                    </select>

                                                </td>
                                                <td></td>
                                            </tr>
                                            <?php $pCounter++;?>
                                            @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                    <br />
                                    <button
                                        {{ !empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1 ? 'disabled' : '' }}
                                        type="button" id="add-transfer" class="btn btn-sm btn-primary">Add
                                        More</button>
                                </div>
                            </div>
                            @if(!empty($ropaDetails['is_final']) && $ropaDetails['is_final'] == 1)
                            @else
                            <!-- Submit Button -->
                            <div class="card-footer bg-transparent mt-auto">
                                <div class="btn-list" style="float:right">
                                    <button type="submit" name="button_action" id="baselineButton" value="Baseline"
                                        class="btn btn-primary">
                                        Submit
                                    </button>
                                    <button type="submit" name="button_action" value="save" class="btn btn-primary">
                                        Save & Exit
                                    </button>
                                </div>
                            </div>
                            @endif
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

table.table-bordered th {
    background-color: #f8f9fa;
    font-weight: 600;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('purposes-container');
    const addButton = document.getElementById('add-purpose');
    const firstSubPurpose = document.querySelector(
        '.purpose-row:nth-child(2)'); // Get the first sub-purpose row
    let purposeCount = 2; // Start counting from 2 (0 and 1 are already used)

    // Add new purpose field by cloning
    addButton.addEventListener('click', function() {
        // Clone the first sub-purpose row
        const newRow = firstSubPurpose.cloneNode(true);

        // Update the elements in the cloned row
        const label = newRow.querySelector('.form-label');
        const textarea = newRow.querySelector('textarea');
        const hiddenInput = newRow.querySelector('input[type="hidden"]');
        const removeBtn = newRow.querySelector('.remove-purpose');

        // Update the label
        label.textContent = `Sub-purpose ${purposeCount}`;

        // Clear the textarea value
        textarea.value = '';

        // Update the name attributes
        textarea.name = `purposes[${purposeCount}][text]`;
        hiddenInput.name = `purposes[${purposeCount}][type]`;
        hiddenInput.value = 'sub';

        // Make sure remove button is visible (in case original was hidden)
        removeBtn.style.display = 'block';

        // Add the new row to the container
        container.appendChild(newRow);
        purposeCount++;
    });

    // Remove purpose field
    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-purpose')) {
            const row = e.target.closest('.purpose-row');

            // Don't allow removal of the main purpose
            if (row.querySelector('[name$="[type]"]').value === 'main') {
                return;
            }

            // Only allow removal if there's more than one sub-purpose
            if (document.querySelectorAll('.purpose-row').length > 2) {
                row.remove();
                // Re-number the remaining purposes
                renumberPurposes();
            }
        }
    });

    function renumberPurposes() {
        const rows = document.querySelectorAll('.purpose-row');
        let subCount = 1;

        rows.forEach((row, index) => {
            const typeInput = row.querySelector('[name$="[type]"]');
            const label = row.querySelector('.form-label');

            if (typeInput.value === 'main') {
                // Skip renumbering the main purpose
                return;
            }

            // Update the label
            if (label) {
                label.textContent = `Sub-purpose ${subCount}`;
                subCount++;
            }

            // Update the array index in the name attributes
            const textarea = row.querySelector('textarea');
            const hiddenInput = row.querySelector('input[type="hidden"]');

            if (textarea && hiddenInput) {
                const newIndex = index;
                textarea.name = `purposes[${newIndex}][text]`;
                hiddenInput.name = `purposes[${newIndex}][type]`;
            }
        });

        purposeCount = subCount;
    }

    // Hide remove button on first sub-purpose if it's the only one
    const initialSubPurposes = document.querySelectorAll('.purpose-row:not(:first-child)');
    if (initialSubPurposes.length === 1) {
        initialSubPurposes[0].querySelector('.remove-purpose').style.display = 'none';
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('recipients-table');
    const tbody = table.querySelector('tbody');
    const addButton = document.getElementById('add-recipient');
    let rowCount = 1; // Start from 1 since we have one initial row

    // Add new recipient row
    addButton.addEventListener('click', function() {
        const newRow = tbody.querySelector('tr').cloneNode(true); // Clone the first row
        rowCount++;

        // Update all input fields
        const nameInput = newRow.querySelector('input[name^="recipients"][name$="[name]"]');
        nameInput.name = `recipients[${rowCount-1}][name]`;
        nameInput.value = '';

        // Update the select element
        const typeSelect = newRow.querySelector('select[name^="recipients"][name$="[type]"]');
        typeSelect.name = `recipients[${rowCount-1}][type]`;
        typeSelect.selectedIndex = 0; // Reset to default option

        // Update contact details
        const postalInput = newRow.querySelector('input[name^="recipients"][name$="[postal_address]"]');
        postalInput.name = `recipients[${rowCount-1}][postal_address]`;
        postalInput.value = '';

        const emailInput = newRow.querySelector('input[name^="recipients"][name$="[email]"]');
        emailInput.name = `recipients[${rowCount-1}][email]`;
        emailInput.value = '';

        const phoneInput = newRow.querySelector('input[name^="recipients"][name$="[phone]"]');
        phoneInput.name = `recipients[${rowCount-1}][phone]`;
        phoneInput.value = '';

        // Add remove button
        const actionCell = newRow.cells[3];
        actionCell.innerHTML =
            '<button type="button" class="btn btn-danger btn-sm remove-recipient">Remove</button>';

        // Append the new row
        tbody.appendChild(newRow);
    });

    // Remove recipient row
    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-recipient')) {
            const row = e.target.closest('tr');
            if (tbody.querySelectorAll('tr').length > 1) { // Don't remove the last row
                row.remove();
                // Renumber remaining rows
                renumberRows();
            }
        }
    });

    // Renumber rows after deletion
    function renumberRows() {
        const rows = tbody.querySelectorAll('tr');
        rowCount = 0;

        rows.forEach((row, index) => {
            rowCount++;

            // Update all form field names
            const nameInput = row.querySelector('input[name^="recipients"][name$="[name]"]');
            const typeSelect = row.querySelector('select[name^="recipients"][name$="[type]"]');
            const postalInput = row.querySelector(
                'input[name^="recipients"][name$="[postal_address]"]');
            const emailInput = row.querySelector('input[name^="recipients"][name$="[email]"]');
            const phoneInput = row.querySelector('input[name^="recipients"][name$="[phone]"]');

            if (nameInput) nameInput.name = `recipients[${index}][name]`;
            if (typeSelect) typeSelect.name = `recipients[${index}][type]`;
            if (postalInput) postalInput.name = `recipients[${index}][postal_address]`;
            if (emailInput) emailInput.name = `recipients[${index}][email]`;
            if (phoneInput) phoneInput.name = `recipients[${index}][phone]`;

            // Show/hide remove button
            const actionCell = row.cells[3];
            if (index === 0) {
                actionCell.innerHTML = ''; // No remove button for first row
            } else if (!actionCell.querySelector('button')) {
                actionCell.innerHTML =
                    '<button type="button" class="btn btn-danger btn-sm remove-recipient">Remove</button>';
            }
        });
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('security-measures-table');
    const tbody = table.querySelector('tbody');
    const addButton = document.getElementById('add-security-measure');
    let rowCount = 1; // Start from 1 since we have one initial row

    // Add new security measure row
    addButton.addEventListener('click', function() {
        const newRow = tbody.querySelector('tr').cloneNode(true); // Clone the first row
        rowCount++;

        // Update all input fields
        const measureInput = newRow.querySelector(
            'input[name^="security_measures"][name$="[security_measure]"]');
        measureInput.name = `security_measures[${rowCount-1}][security_measure]`;
        measureInput.value = '';

        // Update status select
        const statusSelect = newRow.querySelector(
            'select[name^="security_measures"][name$="[status]"]');
        statusSelect.name = `security_measures[${rowCount-1}][status]`;
        statusSelect.selectedIndex = 0;

        // Update type select
        const typeSelect = newRow.querySelector('select[name^="security_measures"][name$="[type]"]');
        typeSelect.name = `security_measures[${rowCount-1}][type]`;
        typeSelect.selectedIndex = 0;

        // Update description input
        const descriptionInput = newRow.querySelector(
            'input[name^="security_measures"][name$="[description]"]');
        descriptionInput.name = `security_measures[${rowCount-1}][description]`;
        descriptionInput.value = '';

        // Add remove button
        const actionCell = newRow.cells[4];
        actionCell.innerHTML =
            '<button type="button" class="btn btn-danger btn-sm remove-security-measure">Remove</button>';

        // Append the new row
        tbody.appendChild(newRow);
    });

    // Remove security measure row
    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-security-measure')) {
            const row = e.target.closest('tr');
            if (tbody.querySelectorAll('tr').length > 1) { // Don't remove the last row
                row.remove();
                // Renumber remaining rows
                renumberRows();
            }
        }
    });

    // Renumber rows after deletion
    function renumberRows() {
        const rows = tbody.querySelectorAll('tr');
        rowCount = 0;

        rows.forEach((row, index) => {
            rowCount++;

            // Update all form field names
            const measureInput = row.querySelector(
                'input[name^="security_measures"][name$="[security_measure]"]');
            const statusSelect = row.querySelector(
                'select[name^="security_measures"][name$="[status]"]');
            const typeSelect = row.querySelector('select[name^="security_measures"][name$="[type]"]');
            const descriptionInput = row.querySelector(
                'input[name^="security_measures"][name$="[description]"]');

            if (measureInput) measureInput.name = `security_measures[${index}][security_measure]`;
            if (statusSelect) statusSelect.name = `security_measures[${index}][status]`;
            if (typeSelect) typeSelect.name = `security_measures[${index}][type]`;
            if (descriptionInput) descriptionInput.name = `security_measures[${index}][description]`;

            // Show/hide remove button
            const actionCell = row.cells[4];
            if (index === 0) {
                actionCell.innerHTML = ''; // No remove button for first row
            } else if (!actionCell.querySelector('button')) {
                actionCell.innerHTML =
                    '<button type="button" class="btn btn-danger btn-sm remove-security-measure">Remove</button>';
            }
        });
    }
});
</script>

<script>
// document.addEventListener('DOMContentLoaded', function() {
//     const table = document.getElementById('transfers-table');
//     const tbody = table.querySelector('tbody');
//     const addButton = document.getElementById('add-transfer');
//     let rowCount = 1; // Start from 1 since we have one initial row

//     // Add new transfer row
//     addButton.addEventListener('click', function() {
//         const newRow = tbody.querySelector('tr').cloneNode(true); // Clone the first row
//         rowCount++;

//         // Update all input fields
//         const orgInput = newRow.querySelector('input[name^="transfers"][name$="[organisation]"]');
//         orgInput.name = `transfers[${rowCount-1}][organisation]`;
//         orgInput.value = '';

//         const addressInput = newRow.querySelector('input[name^="transfers"][name$="[postal_address]"]');
//         addressInput.name = `transfers[${rowCount-1}][postal_address]`;
//         addressInput.value = '';

//         const emailInput = newRow.querySelector('input[name^="transfers"][name$="[email]"]');
//         emailInput.name = `transfers[${rowCount-1}][email]`;
//         emailInput.value = '';

//         const phoneInput = newRow.querySelector('input[name^="transfers"][name$="[phone]"]');
//         phoneInput.name = `transfers[${rowCount-1}][phone]`;
//         phoneInput.value = '';

//         const linkInput = newRow.querySelector('input[name^="transfers"][name$="[tia_link]"]');
//         linkInput.name = `transfers[${rowCount-1}][tia_link]`;
//         linkInput.value = '';

//         // Update all select fields
//         const countrySelect = newRow.querySelector('select[name^="transfers"][name$="[country]"]');
//         countrySelect.name = `transfers[${rowCount-1}][country]`;
//         countrySelect.selectedIndex = 0;

//         const guaranteeSelect = newRow.querySelector('select[name^="transfers"][name$="[guarantee]"]');
//         guaranteeSelect.name = `transfers[${rowCount-1}][guarantee]`;
//         guaranteeSelect.selectedIndex = 0;

//         const statusSelect = newRow.querySelector('select[name^="transfers"][name$="[tia_status]"]');
//         statusSelect.name = `transfers[${rowCount-1}][tia_status]`;
//         statusSelect.selectedIndex = 0;

//         // Add remove button
//         const actionCell = newRow.cells[6];
//         actionCell.innerHTML =
//             '<button type="button" class="btn btn-danger btn-sm remove-transfer">Remove</button>';

//         // Append the new row
//         tbody.appendChild(newRow);
//     });

//     // Remove transfer row
//     tbody.addEventListener('click', function(e) {
//         if (e.target.classList.contains('remove-transfer')) {
//             const row = e.target.closest('tr');
//             if (tbody.querySelectorAll('tr').length > 1) { // Don't remove the last row
//                 row.remove();
//                 // Renumber remaining rows
//                 renumberRows();
//             }
//         }
//     });

//     // Renumber rows after deletion
//     function renumberRows() {
//         const rows = tbody.querySelectorAll('tr');
//         rowCount = 0;

//         rows.forEach((row, index) => {
//             rowCount++;

//             // Update all form field names
//             const orgInput = row.querySelector('input[name^="transfers"][name$="[organisation]"]');
//             const addressInput = row.querySelector(
//                 'input[name^="transfers"][name$="[postal_address]"]');
//             const emailInput = row.querySelector('input[name^="transfers"][name$="[email]"]');
//             const phoneInput = row.querySelector('input[name^="transfers"][name$="[phone]"]');
//             const linkInput = row.querySelector('input[name^="transfers"][name$="[tia_link]"]');
//             const countrySelect = row.querySelector('select[name^="transfers"][name$="[country]"]');
//             const guaranteeSelect = row.querySelector('select[name^="transfers"][name$="[guarantee]"]');
//             const statusSelect = row.querySelector('select[name^="transfers"][name$="[tia_status]"]');

//             if (orgInput) orgInput.name = `transfers[${index}][organisation]`;
//             if (addressInput) addressInput.name = `transfers[${index}][postal_address]`;
//             if (emailInput) emailInput.name = `transfers[${index}][email]`;
//             if (phoneInput) phoneInput.name = `transfers[${index}][phone]`;
//             if (linkInput) linkInput.name = `transfers[${index}][tia_link]`;
//             if (countrySelect) countrySelect.name = `transfers[${index}][country]`;
//             if (guaranteeSelect) guaranteeSelect.name = `transfers[${index}][guarantee]`;
//             if (statusSelect) statusSelect.name = `transfers[${index}][tia_status]`;

//             // Show/hide remove button
//             const actionCell = row.cells[6];
//             if (index === 0) {
//                 actionCell.innerHTML = ''; // No remove button for first row
//             } else if (!actionCell.querySelector('button')) {
//                 actionCell.innerHTML =
//                     '<button type="button" class="btn btn-danger btn-sm remove-transfer">Remove</button>';
//             }
//         });
//     }
// });

document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('transfers-table');
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const addButton = document.getElementById('add-transfer');
    if (!tbody || !addButton) return;

    // Count existing rows
    let rowCount = tbody.querySelectorAll('tr').length;

    // Add new transfer row
    addButton.addEventListener('click', function() {
        const firstRow = tbody.querySelector('tr');
        if (!firstRow) return;

        const newRow = firstRow.cloneNode(true);
        rowCount++;

        // Update all input fields
        const inputs = newRow.querySelectorAll('input');
        inputs.forEach(input => {
            const name = input.name.replace(/\[\d+\]/, `[${rowCount-1}]`);
            input.name = name;
            input.value = '';
        });

        // Update all select fields
        const selects = newRow.querySelectorAll('select');
        selects.forEach(select => {
            const name = select.name.replace(/\[\d+\]/, `[${rowCount-1}]`);
            select.name = name;
            select.selectedIndex = 0;
        });

        // Add remove button
        const actionCell = newRow.cells[newRow.cells.length - 1];
        actionCell.innerHTML =
            '<button type="button" class="btn btn-danger btn-sm remove-transfer">Remove</button>';

        // Append the new row
        tbody.appendChild(newRow);
    });

    // Remove transfer row
    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-transfer')) {
            const row = e.target.closest('tr');
            if (tbody.querySelectorAll('tr').length > 1) {
                row.remove();
                renumberRows();
            }
        }
    });

    // Renumber rows after deletion
    function renumberRows() {
        const rows = tbody.querySelectorAll('tr');
        rowCount = 0;

        rows.forEach((row, index) => {
            rowCount++;

            // Update all form field names
            const inputs = row.querySelectorAll('input');
            inputs.forEach(input => {
                const name = input.name.replace(/\[\d+\]/, `[${index}]`);
                input.name = name;
            });

            const selects = row.querySelectorAll('select');
            selects.forEach(select => {
                const name = select.name.replace(/\[\d+\]/, `[${index}]`);
                select.name = name;
            });

            // Show/hide remove button
            const actionCell = row.cells[row.cells.length - 1];
            if (index === 0 && rows.length > 1) {
                actionCell.innerHTML =
                    '<button type="button" class="btn btn-danger btn-sm remove-transfer">Remove</button>';
            } else if (index === 0) {
                actionCell.innerHTML = '';
            }
        });
    }

    // Initialize remove buttons for existing rows
    renumberRows();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('stakeholders-table');
    const tbody = table.querySelector('tbody');
    const addButton = document.getElementById('add-stakeholder');
    const templateRow = tbody.querySelector('.template-row');
    let rowCount = 5; // Starting after predefined rows

    // Function to toggle required fields based on applicable selection
    function toggleRequiredFields(selectElement) {
        const row = selectElement.closest('tr');
        const isApplicable = selectElement.value === 'Yes';

        // Get all input and select elements in the row except the applicable select itself
        const inputs = row.querySelectorAll('input:not([type="hidden"]), select:not([name*="[applicable]"])');

        inputs.forEach(input => {
            input.required = isApplicable;
            // Toggle visual indication if needed
            if (isApplicable) {
                input.classList.add('required-field');
            } else {
                input.classList.remove('required-field');
            }
        });
    }

    // Add event listener for applicable select changes
    tbody.addEventListener('change', function(e) {
        if (e.target.name && e.target.name.includes('[applicable]')) {
            toggleRequiredFields(e.target);
        }
    });

    // Add new stakeholder row
    addButton.addEventListener('click', function() {
        const newRow = templateRow.cloneNode(true);
        newRow.style.display = ''; // Make the row visible
        newRow.classList.remove('template-row');

        // Update all name attributes with the new index
        const inputs = newRow.querySelectorAll('input');
        const selects = newRow.querySelectorAll('select');

        inputs.forEach(input => {
            input.name = input.name.replace('[0]', `[${rowCount}]`);
            input.value = ''; // Clear any values
        });

        selects.forEach(select => {
            select.name = select.name.replace('[0]', `[${rowCount}]`);
            select.selectedIndex = 0; // Reset to default
        });

        tbody.appendChild(newRow);
        rowCount++;
    });

    // Remove stakeholder row
    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-stakeholder')) {
            const row = e.target.closest('tr');
            // Only allow removal of dynamically added rows (not predefined ones)
            if (row.querySelector('td:first-child input')) {
                row.remove();
                renumberRows();
            }
        }
    });

    // Renumber rows after deletion
    function renumberRows() {
        const dynamicRows = tbody.querySelectorAll('tr:not(:has(td:first-child:not(input)))');
        dynamicRows.forEach((row, index) => {
            const actualIndex = index + 5; // Account for predefined rows
            const inputs = row.querySelectorAll('input');
            const selects = row.querySelectorAll('select');

            inputs.forEach(input => {
                input.name = input.name.replace(/\[\d+\]/, `[${actualIndex}]`);
            });

            selects.forEach(select => {
                select.name = select.name.replace(/\[\d+\]/, `[${actualIndex}]`);
            });
        });
        rowCount = 5 + dynamicRows.length;
    }

    // Initialize required fields for existing rows
    const applicableSelects = tbody.querySelectorAll('select[name*="[applicable]"]');
    applicableSelects.forEach(select => {
        toggleRequiredFields(select);
    });
});
// document.addEventListener('DOMContentLoaded', function() {
//     const table = document.getElementById('stakeholders-table');
//     const tbody = table.querySelector('tbody');
//     const addButton = document.getElementById('add-stakeholder');
//     const templateRow = tbody.querySelector('.template-row');
//     let rowCount = 5; // Starting after predefined rows

//     // Add new stakeholder row
//     addButton.addEventListener('click', function() {
//         const newRow = templateRow.cloneNode(true);
//         newRow.style.display = ''; // Make the row visible
//         newRow.classList.remove('template-row');

//         // Update all name attributes with the new index
//         const inputs = newRow.querySelectorAll('input');
//         const selects = newRow.querySelectorAll('select');

//         inputs.forEach(input => {
//             input.name = input.name.replace('[0]', `[${rowCount}]`);
//             input.value = ''; // Clear any values
//         });

//         selects.forEach(select => {
//             select.name = select.name.replace('[0]', `[${rowCount}]`);
//             select.selectedIndex = 0; // Reset to default
//         });

//         tbody.appendChild(newRow);
//         rowCount++;
//     });

//     // Remove stakeholder row
//     tbody.addEventListener('click', function(e) {
//         if (e.target.classList.contains('remove-stakeholder')) {
//             const row = e.target.closest('tr');
//             // Only allow removal of dynamically added rows (not predefined ones)
//             if (row.querySelector('td:first-child input')) {
//                 row.remove();
//                 renumberRows();
//             }
//         }
//     });

//     // Renumber rows after deletion
//     function renumberRows() {
//         const dynamicRows = tbody.querySelectorAll('tr:not(:has(td:first-child:not(input)))');
//         dynamicRows.forEach((row, index) => {
//             const actualIndex = index + 5; // Account for predefined rows
//             const inputs = row.querySelectorAll('input');
//             const selects = row.querySelectorAll('select');

//             inputs.forEach(input => {
//                 input.name = input.name.replace(/\[\d+\]/, `[${actualIndex}]`);
//             });

//             selects.forEach(select => {
//                 select.name = select.name.replace(/\[\d+\]/, `[${actualIndex}]`);
//             });
//         });
//         rowCount = 5 + dynamicRows.length;
//     }
// });

// $(document).ready(function() {
//     // Initialize all selects with "No" as default to prevent validation errors
//     $('.applicable-select').val('No').trigger('change');

//     // Function to toggle required attribute
//     function toggleRequiredFields(selectElement) {
//         var row = $(selectElement).closest('tr');
//         var isApplicable = $(selectElement).val() === 'Yes';

//         row.find('.stakeholder-field').prop('required', isApplicable);
//     }

//     // Handle change event
//     $(document).on('change', '.applicable-select', function() {
//         toggleRequiredFields(this);
//     });

//     // Add new stakeholder row
//     $('#add-stakeholder').click(function() {
//         var newIndex = $('#stakeholders-table tbody tr:not(.template-row)').length;
//         var templateRow = $('.template-row').clone();

//         // Update names with new index
//         templateRow.find('[name]').each(function() {
//             var name = $(this).attr('name').replace('[0]', '[' + newIndex + ']');
//             $(this).attr('name', name);
//         });

//         templateRow.removeClass('template-row').show();
//         $('#stakeholders-table tbody').append(templateRow);

//         // Set default to "No" for new rows
//         templateRow.find('.applicable-select').val('No').trigger('change');
//     });

//     // Remove stakeholder row
//     $(document).on('click', '.remove-stakeholder', function() {
//         $(this).closest('tr').remove();
//     });

//     // Handle form submission to prevent default validation
//     $('form').on('submit', function(e) {
//         var isValid = true;

//         $('.applicable-select').each(function() {
//             if (!$(this).val()) {
//                 isValid = false;
//                 $(this).addClass('is-invalid');
//             } else {
//                 $(this).removeClass('is-invalid');
//             }
//         });

//         if (!isValid) {
//             e.preventDefault();
//             alert('Please select "Yes" or "No" for all applicable fields');
//         }
//     });
// });
</script>
<script>
// Function to toggle the transfers section
function toggleTransfersSection() {
    const toggle = document.getElementById('transfersToggle');
    const section = document.getElementById('transfersSection');

    if (toggle && section) { // Check if elements exist
        if (toggle.checked) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('transfersToggle');
    const section = document.getElementById('transfersSection');

    if (toggle && section) {
        // Set initial state based on checkbox
        section.style.display = toggle.checked ? 'block' : 'none';
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('specialCategoriesToggle');
    const section = document.getElementById('specialCategoriesSection');

    // Initialize state based on checkbox and localStorage
    const storedState = localStorage.getItem('specialCategoriesVisible');
    const shouldShow = toggle.checked || (storedState !== null && storedState === 'true');

    section.style.display = shouldShow ? 'block' : 'none';
    if (storedState === null) {
        // Only set localStorage if it wasn't set before
        localStorage.setItem('specialCategoriesVisible', shouldShow.toString());
    }

    // Toggle visibility
    toggle.addEventListener('change', function() {
        const isChecked = this.checked;
        section.style.display = isChecked ? 'block' : 'none';
        localStorage.setItem('specialCategoriesVisible', isChecked.toString());
    });
});
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function() {
    // Change the baseline button to type="button" to prevent direct form submission
    $('#baselineButton').prop('type', 'button');

    // Baseline button click handler
    $('#baselineButton').click(function(e) {
        e.preventDefault();

        // First validate the form
        const form = $('#ropaTemplateForm')[0];

        // Check form validity
        if (!form.checkValidity()) {
            // Trigger browser validation messages
            form.reportValidity();
            return;
        }

        // If form is valid, show confirmation dialog
        Swal.fire({
            title: 'Are you sure?',
            text: 'Finalized for the year, not editable and visible to all users.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745', // Green to match success button
            cancelButtonColor: '#6c757d', // Gray
            confirmButtonText: 'Yes, finalize it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Create a hidden input to store the action
                $('<input>').attr({
                    type: 'hidden',
                    name: 'button_action',
                    value: 'Baseline'
                }).appendTo('#ropaTemplateForm');

                // Submit the form
                $('#ropaTemplateForm').submit();
            }
        });
    });
    $("#ropaTemplateForm").submit(function(e) {
        e.preventDefault();
        let buttonAction = $('input[name="button_action"]').val() || 'save';
        var ajaxUrl = '{{ route("user.privacy_services.compliance.ropa.updateTemplate") }}';
        var formdata = new FormData(this);
        formdata.append("action", buttonAction);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
});
</script>