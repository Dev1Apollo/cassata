@if(request('year'))
<?php $year = request('year'); ?>
@endif
<div class="page-body">
    <div class="container-fluid">
        <form id="SebiBasicForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{ $SebiBasicFrom['id'] ?? '' }}" />
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <label class="form-label required">Name</label>
                                    <input type="text" readonly value="{{ $tenant['tenant_name'] ?? '' }}" class="form-control" name="tenant_name" placeholder="Enter Name">
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">Short Name</label>
                                    <input type="text" readonly value="{{ $tenant['short_name'] ?? '' }}" class="form-control" name="short_name" placeholder="Enter Short Name">
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">Location</label>
                                    <input type="text" readonly value="{{ $tenant['address'] ?? '' }}" class="form-control" name="address" placeholder="Enter Location">
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-label required">SEBI Category</label>
                                    <select name="SEBI_category" class="form-control" placeholder="Enter SEBI Category">
                                        <option value="">Select SEBI Category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category['value'] }}" @if(isset($SebiBasicFrom['SEBI_category']) && $SebiBasicFrom['SEBI_category']==$category['value']) {{ 'selected' }} @endif>{{ $category['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">Reporting Period</label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="date" max="9999-12-31" onclick="this.showPicker()" class="form-control" value="{{ $SebiBasicFrom['reporting_from'] ?? '' }}" name="reporting_from" placeholder="Enter Reporting From Date" onchange="validateDateRange()">
                                        </div>
                                        <div class="col-6">
                                            <input type="date" max="9999-12-31" onclick="this.showPicker()" class="form-control" value="{{ $SebiBasicFrom['reporting_to'] ?? '' }}" name="reporting_to" placeholder="Enter Reporting To Date" onchange="validateDateRange()">
                                        </div>
                                    </div>
                                    <!-- Add this right after your date inputs -->
                                    <div id="dateError" class="text-danger mt-2" style="display:none;"></div>
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">Reporting Date</label>
                                    <input type="date" max="9999-12-31" onclick="this.showPicker()" min="{{ date('Y-m-d', strtotime('-30 days')) }}" class="form-control" value="{{ $SebiBasicFrom['reporting_date'] ?? '' }}" name="reporting_date" placeholder="Enter Reporting Date">
                                </div>

                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-label required">Category Justification</label>
                                    <input type="text" class="form-control" value="{{ $SebiBasicFrom['category_justification'] ?? '' }}" name="category_justification" placeholder="Enter Category Justification">
                                </div>
                                <div class="col-md">

                                    <label class="form-label required">Regulated Entity</label>
                                    <select name="regulated_entity" class="form-control" placeholder="Enter Regulated Entity">
                                        <option value="">Select Regulated Entity</option>
                                        @foreach($entities as $entity)
                                        <option value="{{ $entity['value'] }}" @if(isset($SebiBasicFrom['regulated_entity']) && $SebiBasicFrom['regulated_entity']==$entity['value']) {{ 'selected' }} @endif>{{ $entity['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">Reporting Authority</label>
                                    <select name="reporting_authority" class="form-control" placeholder="Enter Reporting Authority">
                                        <option value="">Select Reporting Authority</option>
                                        @foreach($authorities as $authority)
                                        <option value="{{ $authority['value'] }}" @if(isset($SebiBasicFrom['reporting_authority']) && $SebiBasicFrom['reporting_authority']==$authority['value']) {{ 'selected' }} @endif>{{ $authority['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent mt-auto">
                        <div class="btn-list justify-content-center">
                            <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                            <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                Submit
                            </button>
                            <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                BASELINE
                            </button> -->
                        </div>
                    </div>

                </div>
            </div>

        </form>
    </div>
</div>