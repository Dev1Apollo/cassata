<div id="observationsContainer">
    <h5 class="mt-4">Control Summary Of Observations</h5>
    <table class="table table-bordered mt-2" id="ObservationTable">
        <thead>
            <tr>
                <th class="text-center">Control Number</th>
                <th class="text-center">Control Name</th>
                <th class="text-center">Control Description</th>
                <th class="text-center">Status</th>
                <th class="text-center">Auditor Observations</th>
                <th class="text-center">Action</th> <!-- New column for remove button -->
            </tr>
        </thead>
        <tbody>
            @if(!empty($auditControls))
            @foreach($auditControls as $auditControl)
            <tr>
                <td>
                    <select class="form-control" name="control_no[]" onchange="updateSoaClosureDetails(this)">
                        <option value="">Please Select</option>
                        @foreach($audit_controls as $ckey => $control)
                        @if(isset($auditControl['control_no']) && $auditControl['control_no'] == $control['control_no'])
                        <option data-id="{{ $control['id'] }}" value="{{ $control['control_no'] }}" selected>
                            {{ $control['control_no'] }}</option>
                        @else
                        <option data-id="{{ $control['id'] }}" value="{{ $control['control_no'] }}">
                            {{ $control['control_no'] }}</option>
                        @endif
                        @endforeach
                    </select>
                </td>
                <td>
                    <span class="control-name_show">{{ $auditControl['control_name'] ?? '' }}</span>
                    <input class="form-control control-name" value="{{ $auditControl['control_name'] ?? '' }}"
                        type="hidden" name="control_name[]" placeholder="Control Name">
                </td>
                <td>
                    <span class="control-description_new">{{ $auditControl['control_description'] ?? '' }}</span>
                    <input placeholder="Enter Description..." value="{{ $auditControl['control_description'] ?? '' }}"
                        class="form-control control-description" type="hidden" name="control_description[]">
                </td>
                <td>
                    <select name="control_status[]">
                        <option value="">Select</option>
                        <option value="Major Non Conformity" @if(isset($auditControl['status']) &&
                            $auditControl['status']=="Major Non Conformity" ) {{ "selected" }} @endif>Major Non
                            Conformity</option>
                        <option value="Minor Non Conformity" @if(isset($auditControl['status']) &&
                            $auditControl['status']=="Minor Non Conformity" ) {{ "selected" }} @endif>Minor Non
                            Conformity</option>
                        <option value="Opportunity for Improvement" @if(isset($auditControl['status']) &&
                            $auditControl['status']=="Opportunity for Improvement" ) {{ "selected" }} @endif>Opportunity
                            for Improvement</option>
                        <option value="Positives" @if(isset($auditControl['status']) &&
                            $auditControl['status']=="Positives" ) {{ "selected" }} @endif>Positives</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" minlength="30" rows="2" name="auditor_observations[]"
                        placeholder="Please Update...">{{ $auditControl['auditor_observations'] ?? '' }}</textarea>
                    <small class="text-muted">Minimum 30 characters required.</small>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-row">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 7l16 0" />
                            <path d="M10 11l0 6" />
                            <path d="M14 11l0 6" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </button>
                </td>
            </tr>
            @endforeach
            @endif
            <tr>
                <td>
                    <select class="form-control" name="control_no[]" onchange="updateSoaClosureDetails(this)">
                        <option value="">Please Select</option>
                        @if(!empty($audit_controls))
                        @foreach($audit_controls as $ckey => $control)
                        <option data-id="{{ $control['id'] }}" value="{{ $control['control_no'] }}">
                            {{ $control['control_no'] }}</option>
                        @endforeach
                        @endif
                    </select>
                </td>
                <td>
                    <span class="control-name_show"></span>
                    <input class="form-control control-name" type="hidden" name="control_name[]"
                        placeholder="Control Name">
                </td>
                <td>
                    <span class="control-description_new"></span>
                    <input placeholder="Enter Description..." class="form-control control-description" type="hidden"
                        name="control_description[]">
                </td>
                <td>
                    <select name="control_status[]">
                        <option value="">Select</option>
                        <option value="Major Non Conformity">Major Non Conformity</option>
                        <option value="Minor Non Conformity">Minor Non Conformity</option>
                        <option value="Opportunity for Improvement">Opportunity for Improvement</option>
                        <option value="Positives">Positives</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" minlength="30" rows="2" name="auditor_observations[]"
                        placeholder="Please Update..."></textarea>
                    <small class="text-muted">Minimum 30 characters required.</small>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-row">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 7l16 0" />
                            <path d="M10 11l0 6" />
                            <path d="M14 11l0 6" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg></button>
                </td>
            </tr>
        </tbody>
    </table>

    <input type="button" class="btn btn-sm btn-primary" id="addNewAuditControl" value="Add More" />

</div>