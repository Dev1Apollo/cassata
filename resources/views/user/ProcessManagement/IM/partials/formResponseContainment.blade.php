<!-- resources/views/incidents/create.blade.php -->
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
                    <a href="javascript:void(0);" onclick="window.history.back();"
                        class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.ProcessManagement.IM.partials.tabmenu')
        <!-- <br /> -->
        <form id="incidentForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($incident))
            <input type="hidden" name="id" value="{{ $incident->id }}">
            @endif
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="page" value="{{ 'ResponseContainmentCreate' }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Procedure Invoked -->
                                <div class="col-md-3">
                                    <label for="procedureInvoked" class="form-label required required-field">Procedure
                                        Invoked</label>
                                    <select class="form-select" id="procedure_invoked" name="procedure_invoked"
                                        required>
                                        <option value="">Select procedure</option>
                                        <option value="Data Breach"
                                            {{ (isset($incident) && $incident->procedure_invoked) == 'Data Breach' ? 'selected' : '' }}>
                                            Data Breach</option>
                                        <option value="Major"
                                            {{ (isset($incident) && $incident->procedure_invoked) == 'Major' ? 'selected' : '' }}>
                                            Major</option>
                                        <option value="Other"
                                            {{ (isset($incident) && $incident->procedure_invoked) == 'Other' ? 'selected' : '' }}>
                                            Other</option>
                                    </select>
                                    <!-- <div class="form-text">Which management procedure was invoked</div> -->
                                </div>

                                <!-- Response Team Assembled -->
                                <div class="col-md-3">
                                    <label for="responseTeam" class="form-label required required-field">Response Team
                                        Assembled</label>
                                    <?php $userId = []; ?>
                                    @if(!empty($incident->responseTeamMembers))
                                    @foreach($incident->responseTeamMembers as $responseTeamMembers)
                                    <?php $userId[] = $responseTeamMembers->team_member_name; ?>
                                    @endforeach
                                    @endif
                                    <select class="form-select select2" id="response_team" name="response_team[]"
                                        multiple required>
                                        @foreach($users as $user)
                                        <option value="{{ $user['id'] }}"
                                            {{ (isset($incident) && !empty($userId)  && in_array($user['id'], $userId) ? 'selected' : '') }}>
                                            {{ $user['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <!-- <input type="text" class="form-control mt-2" id="additionalTeamMembers"
                                        placeholder="Enter additional team members not in system (comma separated)">
                                    <div class="form-text">Date/time and members of the assembled team</div> -->
                                </div>
                                <div class="col-md-3">
                                    <label for="responseTeam" class="form-label required required-field">Date/time
                                        Response Team
                                        Assembled</label>
                                    <input type="datetime-local" class="form-control" id="team_assembled_datetime"
                                        name="team_assembled_datetime" onclick="this.showPicker()"
                                        value="{{ isset($incident) && $incident->team_assembled_datetime != '' ? date('Y-m-d\TH:i',strtotime($incident->team_assembled_datetime)) : '' }}"
                                        required>
                                </div>

                                <!-- Containment Actions -->
                                <div class="col-md-3">
                                    <label for="containmentActions"
                                        class="form-label required required-field">Containment
                                        Actions</label>
                                    <textarea class="form-control" id="containment_actions" name="containment_actions"
                                        rows="3" minlength="30" required
                                        placeholder="Specific actions taken to contain the incident/breach">{{ $incident->containment_actions ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                    @error('containment_actions')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                </div>

                                <!-- Containment Status -->
                                <div class="col-md-3">
                                    <label for="containmentStatus"
                                        class="form-label required required-field">Containment
                                        Status</label>
                                    <select class="form-select" id="containment_status" name="containment_status"
                                        required>
                                        <option value="">Select status</option>
                                        <option value="Contained"
                                            {{ (isset($incident) && $incident->containment_status == 'Contained') ? 'selected' : '' }}>
                                            Contained</option>
                                        <option value="Investigating"
                                            {{ (isset($incident) && $incident->containment_status == 'Investigating') ? 'selected' : '' }}>
                                            Investigating</option>
                                        <option value="Eradicated"
                                            {{ (isset($incident) && $incident->containment_status == 'Eradicated') ? 'selected' : '' }}>
                                            Eradicated</option>
                                    </select>
                                    @error('containment_status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Emergency Change Required -->
                                <div class="col-md-3">
                                    <label class="form-label required required-field">Emergency Change Required?</label>
                                    <select class="form-select" id="emergency_change_required"
                                        name="emergency_change_required" required>
                                        <option value="">Select status</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->emergency_change_required == 'Yes') ? 'selected' : '' }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->emergency_change_required == 'No') ? 'selected' : '' }}>
                                            No</option>
                                    </select>
                                    @error('emergency_change_required')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Emergency Change Management (shown only when Yes is selected) -->
                                <div class="col-md-12" id="emergencyChangeSection" style="display: none;">
                                    <div class="card border mb-3">
                                        <div class="card-header bg-light">Emergency Change Management</div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label for="approvedBy" class="form-label">Approved By</label>
                                                    <select class="form-select" id="emergency_change_approved_by"
                                                        name="emergency_change_approved_by">
                                                        <option value="">Select approver</option>
                                                        @foreach($users as $user)
                                                        <option value="{{ $user['id'] }}"
                                                            {{ (isset($incident) && $incident->emergency_change_approved_by == $user['id']) ? 'selected' : '' }}>
                                                            {{ $user['name'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="changeRequestNumber" class="form-label">Change Request
                                                        Number</label>
                                                    <input type="text" class="form-control"
                                                        id="emergency_change_request_number"
                                                        name="emergency_change_request_number"
                                                        value="{{ $incident->emergency_change_request_number ?? '' }}"
                                                        placeholder="Emergency change request number">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="changeDeployedDate" class="form-label">Deployment
                                                        Date/Time</label>
                                                    <input type="datetime-local" class="form-control"
                                                        id="emergency_change_deployed_date" onclick="this.showPicker()"
                                                        name="emergency_change_deployed_date"
                                                        value="{{ isset($incident) && $incident->emergency_change_deployed_date ? date('Y-m-d\TH:i',strtotime($incident->emergency_change_deployed_date)) : '' }}">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="changeDetails" class="form-label">Change Details</label>
                                                    <textarea class="form-control" id="emergency_change_details"
                                                        name="emergency_change_details" rows="3" minlength="30"
                                                        placeholder="Details on emergency change">{{ $incident->emergency_change_details ?? '' }}</textarea>
                                                    <small class="text-muted">Minimum 30 characters required.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Analyze & Confirm Containment -->
                                <div class="col-md-12">
                                    <label for="containmentConfirmation"
                                        class="form-label required required-field">Analyze &
                                        Confirm Containment and Resolution</label>
                                    <textarea class="form-control" id="containment_confirmation"
                                        name="containment_confirmation" rows="4" minlength="30" required
                                        placeholder="Status of analysis and confirmation">{{ $incident->containment_confirmation ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                    @error('containment_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="linkDocuments" class="form-label required">Link Documents</label>
                                    <select name="linkDocuments[]" class="select2 w-100" multiple required>
                                        <option value="">Please Select</option>
                                        <?php $docs = array(); ?>
                                        @if(isset($incident->documents))
                                        <?php  $docs = array_column($incident->documents->toArray(), 'document_id'); ?>
                                        @endif
                                        @foreach($documents as $document)
                                        <option value="{{ $document['id'] }}" @if(in_array($document['id'],$docs))
                                            selected="" @endif>{{ $document['version'] }}
                                            {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="button" class="btn btn-secondary me-2"
                                    onclick="prevSection()">Previous</button>
                                <button type="submit" class="btn btn-primary float-end">Next</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Add JavaScript for dynamic fields and validation -->
<script>
document.getElementById('emergency_change_required').addEventListener('change', function() {
    // document.getElementById('emergencyChangeSection').style.display =
    //  this.value === 'Yes' ? 'block' : 'none';
    const emergencySection = document.getElementById('emergencyChangeSection');
    emergencySection.style.display = this.value === 'Yes' ? 'block' : 'none';

    // Toggle required attribute based on selection
    const emergencyFields = emergencySection.querySelectorAll('input, select, textarea');
    emergencyFields.forEach(field => {
        field.required = this.value === 'Yes';
    });
});
document.addEventListener('DOMContentLoaded', function() {
    // var emergency_change_required = document.getElementById('emergency_change_required').value
    // document.getElementById('emergencyChangeSection').style.display = emergency_change_required === 'Yes' ?
    //     'block' : 'none';

    const emergencySelect = document.getElementById('emergency_change_required');
    const emergencySection = document.getElementById('emergencyChangeSection');

    emergencySection.style.display = emergencySelect.value === 'Yes' ? 'block' : 'none';

    // Set required fields if "Yes" is already selected
    if (emergencySelect.value === 'Yes') {
        const emergencyFields = emergencySection.querySelectorAll('input, select, textarea');
        emergencyFields.forEach(field => {
            field.required = true;
        });
    }

});

function prevSection() {
    var url = "{{ route('user.process_management.im.createClassificationTriage', $incident->id ?? '') }}"
    window.location.href = url;
}

function nextSection() {
    var url = "{{ route('user.process_management.im.createNotificationCommunication') }}"
    window.location.href = url;
}
</script>