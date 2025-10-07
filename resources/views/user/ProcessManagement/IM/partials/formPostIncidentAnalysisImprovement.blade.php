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
            <input type="hidden" name="page" value="{{ 'PostIncidentAnalysisImprovementCreate' }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- RCA Status -->
                                <div class="col-md-4">
                                    <label for="rcaStatus" class="form-label required-field required">Root-cause
                                        Analysis (RCA)
                                        Status</label>
                                    <select class="form-select" name="rca_status" id="rca_status" required>
                                        <option value="">Select</option>
                                        <option value="Yet to Start"
                                            {{ (isset($incident) && $incident->rca_status == 'Yet to Start') ? 'selected' : (old('rca_status') == 'Yet to Start' ? 'selected' : '') }}>
                                            Yet to Start</option>
                                        <option value="In Progress"
                                            {{ (isset($incident) && $incident->rca_status == 'In Progress') ? 'selected' : (old('rca_status') == 'In Progress' ? 'selected' : '') }}>
                                            In Progress</option>
                                        <option value="Completed"
                                            {{ (isset($incident) && $incident->rca_status == 'Completed') ? 'selected' : (old('rca_status') == 'Completed' ? 'selected' : '') }}>
                                            Completed</option>
                                    </select>

                                </div>

                                <!-- Identified Root Cause -->
                                <div class="col-md-4">
                                    <label for="rootCause" class="form-label required-field required">Identified Root
                                        Cause</label>
                                    <textarea class="form-control" id="root_cause" name="root_cause" rows="3" required
                                        placeholder="Description of the underlying cause (included in RCA)">{{ $incident->root_cause ?? old('root_cause') }}</textarea>
                                </div>

                                <!-- Lessons Learned -->
                                <div class="col-md-4">
                                    <label for="lessonsLearned" class="form-label required-field required">Lessons
                                        Learned</label>
                                    <textarea class="form-control" id="lessons_learned" name="lessons_learned" rows="3"
                                        required
                                        placeholder="Key takeaways from the incident response process (included in RCA)">{{ $incident->lessons_learned ?? old('lessons_learned') }}</textarea>
                                </div>

                                <!-- CA/PA Actions -->
                                <div class="col-md-4">
                                    <label for="correctiveActions" class="form-label required-field required">CA/PA
                                        Actions</label>
                                    <textarea class="form-control" id="corrective_actions" name="corrective_actions"
                                        rows="3" required
                                        placeholder="Corrective/Preventive Actions identified and assigned (included in RCA)">{{ $incident->corrective_actions ?? old('corrective_actions') }}</textarea>
                                </div>

                                <!-- Update Containment Procedures -->
                                <div class="col-md-4">
                                    <label class="form-label required">Update 'Containment' Procedures</label>
                                    <select class="form-select" name="update_procedures" id="updateProceduresYes"
                                        required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->update_procedures == 'Yes') ? 'selected' : (old('update_procedures') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->update_procedures == 'No') ? 'selected' : (old('update_procedures') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>

                                </div>

                                <!-- Procedure Update Details (Conditional) -->
                                <div class="col-md-4" id="procedureUpdateContainer" style="display:none;">
                                    <label for="procedureUpdateDetails" class="form-label required">Procedure Update
                                        Details</label>
                                    <textarea class="form-control" id="procedure_update_details"
                                        name="procedure_update_details" rows="3"
                                        placeholder="Which documents were updated with what information (at high level)">{{ $incident->procedure_update_details ?? old('procedure_update_details') }}</textarea>
                                </div>

                                <!-- Change Management Reference -->
                                <div class="col-md-4">
                                    <label for="changeManagementRef" class="form-label required">Change Management
                                        Reference</label>
                                    <input type="text" class="form-control" id="change_management_ref" required
                                        name="change_management_ref"
                                        placeholder="Link or ticket number for change records"
                                        value="{{ $incident->change_management_ref ?? old('change_management_ref') }}">
                                </div>

                                <!-- Configuration Management Reference -->
                                <div class="col-md-4">
                                    <label for="configManagementRef" class="form-label required">Configuration
                                        Management
                                        Reference</label>
                                    <input type="text" class="form-control" id="config_management_ref" required
                                        name="config_management_ref"
                                        placeholder="Link or ticket number for configuration records"
                                        value="{{ $incident->config_management_ref ?? old('config_management_ref') }}">
                                </div>

                                <!-- Final Report Generated -->
                                <div class="col-md-4">
                                    <label class="form-label required">Final Incident Report Generated</label>
                                    <select class="form-select" name="final_report_generated" id="finalReportYes"
                                        required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->final_report_generated == 'Yes') ? 'selected' : (old('final_report_generated') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->final_report_generated == 'No') ? 'selected' : (old('final_report_generated') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>
                                </div>

                                <!-- Report Location (Conditional) -->
                                <div class="col-md-4" id="reportLocationContainer" style="display:none;">
                                    <label for="reportLocation" class="form-label required">Incident Report
                                        Details</label>
                                    <textarea class="form-control" id="report_details" name="report_details" rows="3"
                                        placeholder="Details about the final incident report">{{ $incident->report_details ?? old('report_details') }}</textarea>
                                    <!-- <div class="form-text mt-2">
                                        <input type="file" class="form-control" id="reportUpload">
                                        <small>Or upload final report document</small>
                                    </div> -->
                                </div>
                                <div class="col-md-4">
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
function prevSection() {
    var url = "{{ route('user.process_management.im.createResolutionRecovery',$incident->id ?? '') }}"
    window.location.href = url;
}

function nextSection() {
    var url = "{{ route('user.process_management.im.createClosure') }}"
    window.location.href = url;
}

document.getElementById('updateProceduresYes').addEventListener('change', function() {
    document.getElementById('procedureUpdateContainer').style.display =
        this.value === 'Yes' ? 'block' : 'none';
    const procedureUpdateContainer = document.getElementById('procedureUpdateContainer');
    const procedureUpdate = procedureUpdateContainer.querySelectorAll('input, textarea');
    procedureUpdate.forEach(field => {
        field.required = this.value === 'Yes';
    });
});

// Show/hide report location
document.getElementById('finalReportYes').addEventListener('change', function() {
    document.getElementById('reportLocationContainer').style.display =
        this.value === 'Yes' ? 'block' : 'none';

    const reportLocationContainer = document.getElementById('reportLocationContainer');
    const reportLocation = reportLocationContainer.querySelectorAll('input, textarea');
    reportLocation.forEach(field => {
        field.required = this.value === 'Yes';
    });
});

document.addEventListener('DOMContentLoaded', function() {
    var updateProceduresYes = document.getElementById('updateProceduresYes').value;
    document.getElementById('procedureUpdateContainer').style.display = updateProceduresYes === 'Yes' ?
        'block' : 'none';
    const procedureUpdateContainer = document.getElementById('procedureUpdateContainer');
    // const procedureUpdate = procedureUpdateContainer.querySelectorAll('input, textarea');
    // procedureUpdate.forEach(field => {
    //     field.required = this.value === 'Yes';
    // });
    if (updateProceduresYes === 'Yes') {
        const procedureUpdate = procedureUpdateContainer.querySelectorAll('input, textarea');
        procedureUpdate.forEach(field => {
            field.required = true;
        });
    }

    var finalReportYes = document.getElementById('finalReportYes').value;
    document.getElementById('reportLocationContainer').style.display =
        finalReportYes === 'Yes' ? 'block' : 'none';

    const reportLocationContainer = document.getElementById('reportLocationContainer');
    // const reportLocation = reportLocationContainer.querySelectorAll('input, textarea');
    // reportLocation.forEach(field => {
    //     field.required = this.value === 'Yes';
    // });
    if (finalReportYes === 'Yes') {
        const reportLocation = reportLocationContainer.querySelectorAll('input, textarea');
        reportLocation.forEach(field => {
            field.required = true;
        });
    }
});
</script>