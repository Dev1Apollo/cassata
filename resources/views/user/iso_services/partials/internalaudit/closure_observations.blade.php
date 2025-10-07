<div id="observationsContainer">
    <h5 class="mt-4">Clause Summary Of Observations</h5>
    <div class="col-md-12 col-xl-12">


        <div id="Observation_Table">
            <div class="observation-row">
                <!-- Clause Dropdown -->
                @if(!empty($audit_clauses))
                @foreach($audit_clauses as $audit_clause)
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Clause Number</label>
                        <select class="form-control clause-select" name="closure_no[]"
                            onchange="updateClosureDetails(this)">
                            <option value="">Please Select</option>
                            @if(!empty($filteredClosures))
                            @foreach($filteredClosures as $ckey => $Closures)
                            @if(isset($audit_clause['clause_no']) && $Closures['closure_name'] ==
                            $audit_clause['clause_no'])
                            <option data-id="{{ $Closures['id'] }}" selected data-name="{{ $Closures['closure_name'] }}"
                                data-description="{{ strip_tags($Closures['closure_description']) }}"
                                value="{{ $Closures['closure_name'] }}">
                                {{ $Closures['closure_name'] }}
                            </option>
                            @else
                            <option data-id="{{ $Closures['id'] }}" data-name="{{ $Closures['closure_name'] }}"
                                data-description="{{ strip_tags($Closures['closure_description']) }}"
                                value="{{ $Closures['closure_name'] }}">
                                {{ $Closures['closure_name'] }}
                            </option>
                            @endif
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Sub-Clause Dropdown -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Sub Clause Number</label>
                        <select class="form-control sub-closure-select" name="sub_closure_no[]"
                            onchange="updateSubClosureDetails(this)">
                            <option value="">Please Select</option>
                        </select>
                    </div>

                    <!-- Child Clause Dropdown (Hidden by Default) -->
                    <div class="col-md-3 mb-3 child-clause-container" style="display: none;">
                        <label class="form-label required">Child Clause Number</label>
                        <select class="form-control child-clause-select" name="child_closure_no[]"
                            onchange="updateChildClosureDetails(this)">
                            <option value="">Please Select</option>
                        </select>
                    </div>

                    <!-- Details Dropdown (Hidden by Default) -->
                    <div class="col-md-3 mb-3 details-container" style="display: none;">
                        <label class="form-label">Details</label>
                        <select class="form-control details-select" name="details[]" onchange="setDetails(this)">
                            <option value="">Please Select</option>
                        </select>
                    </div>

                    <!-- Clause Name -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Clause No</label>
                        <span class="closure-name-new">{{ $audit_clause['clause_no'] ?? "" }}</span>
                        <input class="form-control closure-name" value="{{ $audit_clause['clause_no'] ?? '' }}"
                            type="hidden" name="closure_name[]" placeholder="Closure Name">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Clause Name</label>
                        <span class="closure-name-new">{{ $audit_clause['sub_clause_no'] ?? "" }}</span>
                        <input class="form-control closure-name" type="hidden"
                            value="{{ $audit_clause['sub_clause_no'] ?? '' }}" name="closure_name[]"
                            placeholder="Closure Name">
                    </div>
                    @if($audit_clause['child_clause_no'] != "")
                    <div class="col-md-3 mb-3 child-clause-container-new">
                        <label class="form-label">Child Clause Number</label>
                        <span class="child-clause-select-new">{{ $audit_clause['child_clause_no'] ?? "" }}</span>
                    </div>
                    @endif
                    @if($audit_clause['detail_clause_no'] != "")
                    <div class="col-md-3 mb-3 details-container-new" style="display: none;">
                        <label class="form-label">Clause Details</label>
                        <span class="closure-details-new">{{ $audit_clause['detail_clause_no'] ?? '' }}</span>
                    </div>
                    @endif
                    <!-- Clause Description -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Clause Description</label>
                        <span class="closure-description-new">{{ $audit_clause['clause_description'] ?? '' }}</span>
                        <input class="form-control closure-description"
                            value="{{ $audit_clause['clause_description'] ?? '' }}" type="hidden"
                            name="closure_description[]" placeholder="Enter Description...">
                    </div>

                    <!-- Clause Note -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Clause Note</label>
                        <span class="closure_end_description_new">{{ $audit_clause['clause_note'] ?? '' }}</span>
                        <input class="form-control closure_end_description"
                            value="{{ $audit_clause['clause_note'] ?? '' }}" type="hidden"
                            name="closure_end_description[]">
                    </div>

                    <!-- Status -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Status</label>
                        <select class="form-control" name="closure_status[]">
                            <option value="">Select</option>
                            <option value="Major Non Conformity" @if(isset($audit_clause['status']) &&
                                $audit_clause['status']=="Major Non Conformity" ) {{ 'selected' }} @endif>Major Non
                                Conformity</option>
                            <option value="Minor Non Conformity" @if(isset($audit_clause['status']) &&
                                $audit_clause['status']=="Minor Non Conformity" ) {{ 'selected' }} @endif>Minor Non
                                Conformity</option>
                            <option value="Opportunity for Improvement" @if(isset($audit_clause['status']) &&
                                $audit_clause['status']=="Opportunity for Improvement" ) {{ 'selected' }} @endif>
                                Opportunity for Improvement</option>
                            <option value="Positives" @if(isset($audit_clause['status']) &&
                                $audit_clause['status']=="Positives" ) {{ 'selected' }} @endif>Positives</option>
                        </select>
                    </div>

                    <!-- Auditor Observations -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Auditor Observations <span
                                class="form-label-description"></span></label>
                        <textarea class="form-control" rows="2" minlength="30" name="auditor_closure_observations[]"
                            placeholder="Please Update...">{{ $audit_clause['auditor_observations'] ?? '' }}</textarea>
                        <small class="text-muted">Minimum 30 characters required.</small>
                    </div>

                    <div class="col-md-1 mb-3 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger remove-clause-row">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 7l16 0" />
                                <path d="M10 11l0 6" />
                                <path d="M14 11l0 6" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                        </button>
                    </div>
                </div>
                <br />
                <hr />
                @endforeach
                @endif
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Clause Number</label>
                        <select class="form-control clause-select" name="closure_no[]"
                            onchange="updateClosureDetails(this)">
                            <option value="">Please Select</option>
                            @if(!empty($filteredClosures))
                            @foreach($filteredClosures as $ckey => $Closures)
                            <option data-id="{{ $Closures['id'] }}" data-name="{{ $Closures['closure_name'] }}"
                                data-description="{{ strip_tags($Closures['closure_description']) }}"
                                value="{{ $Closures['closure_name'] }}">
                                {{ $Closures['closure_name'] }}
                            </option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Sub-Clause Dropdown -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Sub Clause Number</label>
                        <select class="form-control sub-closure-select" name="sub_closure_no[]"
                            onchange="updateSubClosureDetails(this)">
                            <option value="">Please Select</option>
                        </select>
                    </div>

                    <!-- Child Clause Dropdown (Hidden by Default) -->
                    <div class="col-md-3 mb-3 child-clause-container" style="display: none;">
                        <label class="form-label required">Child Clause Number</label>
                        <select class="form-control child-clause-select" name="child_closure_no[]"
                            onchange="updateChildClosureDetails(this)">
                            <option value="">Please Select</option>
                        </select>
                    </div>

                    <!-- Details Dropdown (Hidden by Default) -->
                    <div class="col-md-3 mb-3 details-container" style="display: none;">
                        <label class="form-label">Details</label>
                        <select class="form-control details-select" name="details[]" onchange="setDetails(this)">
                            <option value="">Please Select</option>
                        </select>
                    </div>

                    <!-- Clause Name -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Clause Name</label>
                        <span class="closure-name-new"></span>
                        <input class="form-control closure-name" type="hidden" name="closure_name[]"
                            placeholder="Closure Name">
                    </div>

                    <div class="col-md-3 mb-3 child-clause-container-new" style="display: none;">
                        <label class="form-label">Child Clause Number</label>
                        <span class="child-clause-select-new"></span>
                    </div>
                    <div class="col-md-3 mb-3 details-container-new" style="display: none;">
                        <label class="form-label">Clause Details</label>
                        <span class="closure-details-new"></span>
                    </div>
                    <!-- Clause Description -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Clause Description</label>
                        <span class="closure-description-new"></span>
                        <input class="form-control closure-description" type="hidden" name="closure_description[]"
                            placeholder="Enter Description...">
                    </div>

                    <!-- Clause Note -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Clause Note</label>
                        <span class="closure_end_description_new"></span>
                        <input class="form-control closure_end_description" type="hidden"
                            name="closure_end_description[]">
                    </div>

                    <!-- Status -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label required">Status</label>
                        <select class="form-control" name="closure_status[]">
                            <option value="">Select</option>
                            <option value="Major Non Conformity">Major Non Conformity</option>
                            <option value="Minor Non Conformity">Minor Non Conformity</option>
                            <option value="Opportunity for Improvement">Opportunity for Improvement</option>
                            <option value="Positives">Positives</option>
                        </select>
                    </div>

                    <!-- Auditor Observations -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Auditor Observations <span
                                class="form-label-description"></span></label>
                        <textarea class="form-control" rows="2" minlength="30" name="auditor_closure_observations[]"
                            placeholder="Please Update..."></textarea>
                        <small class="text-muted">Minimum 30 characters required.</small>
                    </div>
                    <div class="col-md-1 mb-3 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger remove-clause-row">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 7l16 0" />
                                <path d="M10 11l0 6" />
                                <path d="M14 11l0 6" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                        </button>
                    </div>
                </div>
                <br />
                <hr />

            </div>
        </div>
    </div>
    <input type="button" class="btn btn-sm btn-primary" id="addNewAuditClosure" value="Add More" />
</div>