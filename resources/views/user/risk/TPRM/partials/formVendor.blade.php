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
                    <a href="{{ route("user.tprm.VendorList") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="VendorForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{(!empty($vendor['id'])) ? $vendor['id'] : '' }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Type of Vendor') }}</div>
                                    <select name="typeOfVendor" id="typeOfVendor" class="form-control" required>
                                        <option value="">{{ __('Select Type of Vendor') }}</option>
                                        @foreach ($categories as $category)
                                        <option value="{{ $category['id'] }}" @if(isset($vendor['vendor_category_id'])
                                            && $vendor['vendor_category_id']==$category['id']) {{ 'selected' }} @endif>
                                            {{ $category['vendor_category_name'] }}</option>
                                        @endforeach
                                        <option value="Others">{{ __('Others') }}</option>
                                    </select>
                                    @error('typeOfVendor')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md" style="display: none;" id="OtherVendorDiv">
                                    <div class="form-label required">{{ __('Other Type of Vendor') }}</div>
                                    <input name="otherTypeOfVendor" type="text" class="form-control"
                                        placeholder="{{ __('Enter Type of Vendor') }}"
                                        value="{{(!empty($user['geolocation'])) ? $user['geolocation'] : '' }}">
                                    @error('otherTypeOfVendor')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Type of Service') }}</div>
                                    <select name="typeOfSubVendor" id="typeOfSubVendor" class="form-control" required>
                                        <option value="">{{ __('Select Type Of Sub Vendor') }}</option>
                                        @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory['id'] }}"
                                            @if(isset($vendor['vendor_subcategory_id']) &&
                                            $vendor['vendor_subcategory_id']==$subcategory['id']) {{ 'selected' }}
                                            @endif>{{ $subcategory['vendor_subcategory_name'] }}</option>
                                        @endforeach
                                        <option value="Others">{{ __('Others') }}</option>
                                    </select>
                                    @error('typeOfSubVendor')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md" style="display: none;" id="OtherSubVendorDiv">
                                    <div class="form-label required">{{ __('Other Type of Service') }}</div>
                                    <input name="otherTypeOfSubVendor" type="text" class="form-control"
                                        placeholder="{{ __('Enter Other Service') }}"
                                        value="{{(!empty($user['geolocation'])) ? $user['geolocation'] : '' }}">
                                    @error('otherTypeOfSubVendor')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Vendor Criticality') }}</div>
                                    <select name="vendor_criticality" id="vendor_criticality"
                                        class="form-control selectBox" required>
                                        <option value="">{{ __('Select Criticality') }}</option>
                                        <option value="High" style="background-color:#ED7D31" data-color="#ED7D31"
                                            @if(isset($vendor['vendor_criticality']) &&
                                            $vendor['vendor_criticality']=='High' ) {{ 'selected' }} @endif>
                                            {{ __('High') }}</option>
                                        <option value="Medium" style="background-color:#FFC000" data-color="#FFC000"
                                            @if(isset($vendor['vendor_criticality']) &&
                                            $vendor['vendor_criticality']=='Medium' ) {{ 'selected' }} @endif>
                                            {{ __('Medium') }}</option>
                                        <option value="Low" style="background-color:#008000" data-color="#008000"
                                            @if(isset($vendor['vendor_criticality']) &&
                                            $vendor['vendor_criticality']=='Low' ) {{ 'selected' }} @endif>
                                            {{ __('Low') }}</option>
                                    </select>
                                    @error('vendor_criticality')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Review Frequency') }}</div>
                                    <select name="review_frequency" id="review_frequency" class="form-control" required>
                                        <option value="">{{ __('Select Review Criticality') }}</option>
                                        <option value="Biennial (Two years)" @if(isset($vendor['review_frequency']) &&
                                            $vendor['review_frequency']=='Biennial (Two years)' ) {{ 'selected' }}
                                            @endif>{{ __('Biennial (Two years)') }}</option>
                                        <option value="Annual" @if(isset($vendor['review_frequency']) &&
                                            $vendor['review_frequency']=='Annual' ) {{ 'selected' }} @endif>
                                            {{ __('Annual') }}</option>
                                        <option value="Bi Annual" @if(isset($vendor['review_frequency']) &&
                                            $vendor['review_frequency']=='Bi Annual' ) {{ 'selected' }} @endif>
                                            {{ __('Bi Annual') }}</option>
                                    </select>
                                    @error('review_frequency')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('NDA Status') }}</div>
                                    <select name="NDA_Status" id="NDA_Status" class="form-control" required>
                                        <option value="">{{ __('Select NDA Status') }}</option>
                                        <option value="Signed" @if(isset($vendor['NDA_Status']) &&
                                            $vendor['NDA_Status']=='Signed' ) {{ 'selected' }} @endif>{{ __('Signed') }}
                                        </option>
                                        <option value="Not Signed" @if(isset($vendor['NDA_Status']) &&
                                            $vendor['NDA_Status']=='Not Signed' ) {{ 'selected' }} @endif>
                                            {{ __('Not Signed') }}</option>
                                    </select>
                                    @error('NDA_Status')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <select name="department" id="department" class="form-control" required>
                                        <option value="">{{ __('Select Department') }}</option>
                                        @foreach ($departments as $department)
                                        <option value="{{ $department['id'] }}" @if(isset($vendor['department']) &&
                                            $vendor['department']==$department['id']) {{ 'selected' }} @endif>
                                            {{ $department['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('department')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Vendor Name') }}</div>
                                    <input name="vendor_name" type="text" class="form-control"
                                        placeholder="{{ __('Enter Vendor Name') }}"
                                        value="{{(!empty($vendor['vendor_name'])) ? $vendor['vendor_name'] : '' }}"
                                        required>
                                    @error('vendor_name')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Vendor Website') }}</div>
                                    <input name="vendor_website" required type="text" class="form-control"
                                        placeholder="{{ __('Enter Vendor Website') }}"
                                        value="{{(!empty($vendor['vendor_website'])) ? $vendor['vendor_website'] : '' }}">
                                    @error('vendor_website')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <h3 style="text-align: center;">Primary Contact Details</h3>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Contact Person Name') }}</div>
                                    <input name="vendor_contact_person" type="text" class="form-control"
                                        placeholder="{{ __('Enter Contact Person Name') }}"
                                        value="{{(!empty($vendor['vendor_contact_person'])) ? $vendor['vendor_contact_person'] : '' }}"
                                        required
                                        oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '').replace(/(^\s+|\s+$)/g, '');">
                                    @error('vendor_contact_person')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Contact Person Designation') }}</div>
                                    <input name="vendor_contact_designation" type="text" class="form-control"
                                        placeholder="{{ __('Enter Contact Person Designation') }}"
                                        value="{{(!empty($vendor['vendor_contact_designation'])) ? $vendor['vendor_contact_designation'] : '' }}"
                                        oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '').replace(/(^\s+|\s+$)/g, '');"
                                        required>
                                    @error('vendor_contact_designation')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Contact Number') }}</div>
                                    <input name="vendor_contact_person_number" minlength="10" maxlength="10" type="text"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                        class="form-control" placeholder="{{ __('Enter Contact Number') }}"
                                        value="{{(!empty($vendor['vendor_contact_person_number'])) ? $vendor['vendor_contact_person_number'] : '' }}"
                                        required>
                                    @error('vendor_contact_person_number')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Email') }}</div>
                                    <input name="vendor_email" type="email" class="form-control"
                                        placeholder="{{ __('Enter Email') }}"
                                        value="{{(!empty($vendor['vendor_email'])) ? $vendor['vendor_email'] : '' }}"
                                        required>
                                    @error('vendor_email')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <h3 style="text-align: center;">Secondary Contact Details</h3>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Secondary Contact Person Name') }}</div>
                                    <input name="vendor_alt_contact_person" required type="text" class="form-control"
                                        placeholder="{{ __('Enter Secondary Contact Person Name') }}"
                                        value="{{(!empty($vendor['vendor_alt_contact_person'])) ? $vendor['vendor_alt_contact_person'] : '' }}"
                                        oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '').replace(/(^\s+|\s+$)/g, '');">
                                    @error('vendor_alt_contact_person')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Secondary Contact Person Designation') }}
                                    </div>
                                    <input name="vendor_alt_contact_person_designation" required type="text"
                                        class="form-control"
                                        placeholder="{{ __('Enter Secondary Contact Person Designation') }}"
                                        value="{{(!empty($vendor['vendor_alt_contact_person_designation'])) ? $vendor['vendor_alt_contact_person_designation'] : '' }}"
                                        oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '').replace(/(^\s+|\s+$)/g, '');">
                                    @error('vendor_alt_contact_person_designation')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Secondary Contact Number') }}</div>
                                    <input name="vendor_alt_contact_person_number" required minlength="10"
                                        maxlength="10" type="text"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                        class="form-control" placeholder="{{ __('Enter Secondary Contact Number') }}"
                                        value="{{(!empty($vendor['vendor_alt_contact_person_number'])) ? $vendor['vendor_alt_contact_person_number'] : '' }}">
                                    @error('vendor_alt_contact_person_number')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Secondary Email') }}</div>
                                    <input name="vendor_alt_contact_person_email" required type="email"
                                        class="form-control" placeholder="{{ __('Enter Secondary Email') }}"
                                        value="{{(!empty($vendor['vendor_alt_contact_person_email'])) ? $vendor['vendor_alt_contact_person_email'] : '' }}">
                                    @error('vendor_alt_contact_person_email')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Company SPOC') }}</div>
                                    <select name="company_SPOC" id="company_SPOC" class="form-control" required>
                                        <option value="">{{ __('Select Company SPOC') }}</option>
                                        @foreach ($users as $user)
                                        <option value="{{ $user['id'] }}" @if(isset($vendor['company_SPOC']) &&
                                            $vendor['company_SPOC']==$user['id'] ) {{ 'selected' }} @endif>
                                            {{ $user['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('company_SPOC')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="vendor_status" id="vendor_status" class="form-control" required>
                                        <option value="">{{ __('Select Status') }}</option>
                                        <option value="Under Review" @if(isset($vendor['vendor_status']) &&
                                            $vendor['vendor_status']=='Under Review' ) {{ 'selected' }}
                                            @elseif(!isset($vendor['vendor_status'])) {{ 'selected' }} @endif>
                                            Under Review</option>
                                        <option value="Rejected" @if(isset($vendor['vendor_status']) &&
                                            $vendor['vendor_status']=='Rejected' ) {{ 'selected' }} @endif>
                                            Rejected</option>
                                        @if(isset($vendor['vendor_status']) &&
                                        $vendor['vendor_status']=='Approved' )
                                        <option value="Approved" @if(isset($vendor['vendor_status']) &&
                                            $vendor['vendor_status']=='Approved' ) {{ 'selected' }} @endif>
                                            Approved</option>
                                        @endif


                                    </select>
                                    @error('company_SPOC')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Remarks') }}</div>
                                    <textarea name="remarks" required minlength="30" class="form-control" rows="3"
                                        placeholder="{{ __('Enter Remarks') }}">{{(!empty($vendor['remarks'])) ? $vendor['remarks'] : '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                    @error('remarks')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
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