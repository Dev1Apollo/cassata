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
<style>
.auto-expand {
    min-height: 100px;
    resize: none;
    /* Disable manual resize */
    transition: height 0.2s ease;
}
</style>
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
            <input type="hidden" name="page" value="{{ 'ResolutionRecoveryCreate' }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Resolution Details -->
                                <div class="col-md-4">
                                    <label for="resolutionDetails" class="form-label required-field required">Resolution
                                        Details</label>
                                    <textarea class="form-control auto-expand" id="resolution_details"
                                        name="resolution_details" rows="4" required
                                        placeholder="Describe how the incident/breach was resolved (minimum 50 characters)"
                                        minlength="50">{{ $incident->resolution_details ?? old('resolution_details') }}</textarea>
                                </div>

                                <!-- Workaround Implemented -->
                                <div class="col-md-4">
                                    <label class="form-label required">Workaround Implemented</label>
                                    <select class="form-select" id="workaroundImplemented" name="workaround_implemented"
                                        required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->workaround_implemented == 'Yes') ? 'selected' : (old('workaround_implemented') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->workaround_implemented == 'No') ? 'selected' : (old('workaround_implemented') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>
                                </div>

                                <!-- Workaround Details (Conditional) -->
                                <div class="col-md-4" id="workaroundDetailsContainer" style="display:none;">
                                    <label for="workaroundDetails" class="form-label required">Workaround
                                        Details</label>
                                    <textarea class="form-control" id="workaround_details" name="workaround_details"
                                        rows="3"
                                        placeholder="Provide all available details of the temporary workaround">{{ $incident->workaround_details ?? old('workaround_details') }}</textarea>
                                </div>

                                <!-- Permanent Fix -->
                                <div class="col-md-4">
                                    <label class="form-label required">Permanent Fix</label>
                                    <select class="form-select" id="permanentFix" name="permanent_fix" required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->permanent_fix == 'Yes') ? 'selected' : (old('permanent_fix') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->permanent_fix == 'No') ? 'selected' : (old('permanent_fix') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>
                                </div>

                                <!-- Permanent Fix Details (Conditional) -->
                                <div class="col-md-4" id="permanentFixDetailsContainer" style="display:none;">
                                    <label for="permanentFixDetails" class="form-label required">Permanent Fix
                                        Details</label>
                                    <textarea class="form-control" id="permanent_fix_details"
                                        name="permanent_fix_details" rows="3"
                                        placeholder="Provide all available details of the permanent fix">{{ $incident->permanent_fix_details ?? old('permanent_fix_details') }}</textarea>
                                </div>

                                <!-- Change/Release Details -->
                                <div class="col-md-4">
                                    <label for="changeReleaseDetails" class="form-label required">Change/Release
                                        Details</label>
                                    <textarea class="form-control" id="change_release_details"
                                        name="change_release_details" rows="3" required
                                        placeholder="Information about any changes or releases deployed">{{ $incident->change_release_details ?? old('change_release_details') }}</textarea>
                                </div>

                                <!-- Resolved By -->
                                <div class="col-md-4">
                                    <label for="resolvedBy" class="form-label required-field required">Resolved
                                        By</label>
                                    <select class="form-select" id="resolved_by" name="resolved_by" required>
                                        <option value="">Select user/team</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user['id'] }}"
                                            {{ (isset($incident) && $incident->resolved_by == $user['id']) ? 'selected' : (old('resolved_by') == $user['id'] ? 'selected' : '') }}>
                                            {{ $user['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Resolution Date/Time -->
                                <div class="col-md-4">
                                    <label for="resolutionDateTime"
                                        class="form-label required-field required">Resolution
                                        Date/Time</label>
                                    <input type="datetime-local" class="form-control" id="resolution_datetime"
                                        name="resolution_datetime" required onclick="this.showPicker()"
                                        value="{{ isset($incident) && $incident->resolution_datetime != '' ? date('Y-m-d\TH:i', strtotime($incident->resolution_datetime)) : old('resolution_datetime') }}"
                                        max="{{ now()->format('Y-m-d\TH:i') }}">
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
    var url = "{{ route('user.process_management.im.createNotificationCommunication',$incident->id ?? '') }}"
    window.location.href = url;
}

function nextSection() {
    var url = "{{ route('user.process_management.im.createPostIncidentAnalysisImprovement') }}"
    window.location.href = url;
}
document.addEventListener('DOMContentLoaded', function() {
    var workaroundImplemented = document.getElementById('workaroundImplemented').value
    document.getElementById('workaroundDetailsContainer').style.display = workaroundImplemented === 'Yes' ?
        'block' : 'none';
    const workaroundDetailsContainer = document.getElementById('workaroundDetailsContainer');
    const workaroundDetails = workaroundDetailsContainer.querySelectorAll('input, textarea');
    workaroundDetails.forEach(field => {
        field.required = this.value === 'Yes';
    });

    var permanentFix = document.getElementById('permanentFix').value
    document.getElementById('permanentFixDetailsContainer').style.display = permanentFix === 'Yes' ?
        'block' : 'none';

    const permanentFixDetailsContainer = document.getElementById('permanentFixDetailsContainer');
    const permanentFixDetails = permanentFixDetailsContainer.querySelectorAll('input, textarea');
    permanentFixDetails.forEach(field => {
        field.required = this.value === 'Yes';
    });
});

document.getElementById('workaroundImplemented').addEventListener('change', function() {
    document.getElementById('workaroundDetailsContainer').style.display =
        this.value === 'Yes' ? 'block' : 'none';
    const workaroundDetailsContainer = document.getElementById('workaroundDetailsContainer');
    const workaroundDetails = workaroundDetailsContainer.querySelectorAll('input, textarea');
    workaroundDetails.forEach(field => {
        field.required = this.value === 'Yes';
    });
});

document.getElementById('permanentFix').addEventListener('change', function() {
    document.getElementById('permanentFixDetailsContainer').style.display =
        this.value === 'Yes' ? 'block' : 'none';
    const permanentFixDetailsContainer = document.getElementById('permanentFixDetailsContainer');
    const permanentFixDetails = permanentFixDetailsContainer.querySelectorAll('input, textarea');
    permanentFixDetails.forEach(field => {
        field.required = this.value === 'Yes';
    });
});
</script>