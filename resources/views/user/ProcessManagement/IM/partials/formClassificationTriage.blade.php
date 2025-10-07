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
        <form id="incidentForm" method="POST" action="#" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($incident))
            <input type="hidden" name="id" value="{{ $incident->id }}">
            @endif
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="page" value="{{ 'ClassificationTriageCreate' }}">

            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="analysisDateTime" class="form-label required-field required">Analysis
                                        Date/Time</label>
                                    <input type="datetime-local" class="form-control" id="analyze_assign_datetime"
                                        name="analyze_assign_datetime" onclick="this.showPicker()"
                                        value="{{ old('analyze_assign_datetime', isset($incident) && $incident->analyze_assign_datetime != '' ? date('Y-m-d\TH:i',strtotime($incident->analyze_assign_datetime)) : '') }}"
                                        max="{{ now()->format('Y-m-d\TH:i') }}" required>
                                    @error('analyze_assign_datetime')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="assignedTo" class="form-label required-field required">Assigned
                                        To</label>
                                    <select class="form-select" id="assigned_to" name="assigned_to" required>
                                        <option value="">Select Incident Manager</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user['id'] }}"
                                            {{ (isset($incident) && $incident->assigned_to == $user['id'] ? 'selected' : (old('assigned_to') == $user['id'] ? 'selected' : '')) }}>
                                            {{ $user['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('assigned_to')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label required">Is there any business critical
                                        data involved?</label>

                                    <select class="form-select" id="data_involved" name="data_involved" required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->data_involved == 'Yes' ? 'selected' : (old('data_involved') == 'Yes' ? 'selected' : '')) }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->data_involved == 'No' ? 'selected' : (old('data_involved') == 'No' ? 'selected' : '')) }}>
                                            No</option>
                                    </select>
                                    @error('data_involved')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Is the data involved 'Personal data'?</label>
                                    <select class="form-select" id="personal_data_involved"
                                        name="personal_data_involved"
                                        {{ (isset($incident) && $incident->data_involved) == 'No' ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->personal_data_involved == 'Yes' ? 'selected' : (old('personal_data_involved') == 'Yes' ? 'selected' : '')) }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->personal_data_involved == 'No' ? 'selected' : (old('personal_data_involved') == 'No' ? 'selected' : '')) }}>
                                            No</option>
                                    </select>
                                    @error('personal_data_involved')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="col-md-3">
                                    <label for="impactedDataDescription"
                                        class="form-label required-field required">Impacted Data
                                        Description</label>
                                    <textarea class="form-control" id="impacted_data_description"
                                        name="impacted_data_description" rows="3" minlength="30" required
                                        placeholder="Details of the data involved (e.g., type, volume, sensitivity)">{{ $incident->impacted_data_description ?? old('impacted_data_description') }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                    @error('impacted_data_description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label required">Productivity Impact?</label>
                                    <select class="form-select" id="productivity_impact" name="productivity_impact"
                                        required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->productivity_impact == 'Yes' ? 'selected' : (old('productivity_impact') == 'Yes' ? 'selected' : '')) }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->productivity_impact == 'No' ? 'selected' : (old('productivity_impact') == 'No' ? 'selected' : '')) }}>
                                            No</option>
                                    </select>
                                    @error('productivity_impact')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label"> Assess Imapct to Productivity</label>
                                    <textarea class="form-control" id="productivity_impact_details"
                                        name="productivity_impact_details" rows="3" minlength="30"
                                        placeholder="If Yes, assess impact to productivity">{{ $incident->productivity_impact_details ?? old('productivity_impact_details') }}</textarea>
                                    <small class="text-muted">If Yes, Minimum 30 characters required.</small>
                                    @error('productivity_impact_details')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>



                                <div class="col-md-3">
                                    <label class="form-label required">Is the incident impacting critical business
                                        process?</label>
                                    <select class="form-select" id="business_critical" name="business_critical"
                                        required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->business_critical == 'Yes' ? 'selected' : (old('business_critical') == 'Yes' ? 'selected' : '')) }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->business_critical == 'No' ? 'selected' : (old('business_critical') == 'No' ? 'selected' : '')) }}>
                                            No</option>
                                    </select>
                                    @error('business_critical')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="incidentCategory" class="form-label required-field required">Incident
                                        Category</label>
                                    <select class="form-select" id="incident_category" name="incident_category"
                                        required>
                                        <option value="">Select category</option>
                                        <option value="data_breach"
                                            {{ (isset($incident) && $incident->incident_category == 'data_breach' ? 'selected' : (old('incident_category') == 'data_breach' ? 'selected' : '')) }}>
                                            Data Breach</option>
                                        <option value="system_outage"
                                            {{ (isset($incident) && $incident->incident_category == 'system_outage' ? 'selected' : (old('incident_category') == 'system_outage' ? 'selected' : '')) }}>
                                            System Outage</option>
                                        <option value="malware"
                                            {{ (isset($incident) && $incident->incident_category == 'malware' ? 'selected' : (old('incident_category') == 'malware' ? 'selected' : '')) }}>
                                            Malware Infection</option>
                                        <option value="other"
                                            {{ (isset($incident) && $incident->incident_category == 'other' ? 'selected' : (old('incident_category') == 'other' ? 'selected' : '')) }}>
                                            Other</option>
                                    </select>
                                    @error('incident_category')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="incidentSeverity" class="form-label required-field required">Incident
                                        Severity</label>
                                    <select class="form-select" id="incident_severity" name="incident_severity"
                                        required>
                                        <option value="">Select severity</option>
                                        <option value="Critical"
                                            {{ (isset($incident) && $incident->incident_severity == 'Critical' ? 'selected' : (old('incident_severity') == 'Critical' ? 'selected' : '')) }}>
                                            Critical</option>
                                        <option value="High"
                                            {{ (isset($incident) && $incident->incident_severity == 'High' ? 'selected' : (old('incident_severity') == 'High' ? 'selected' : '')) }}>
                                            High</option>
                                        <option value="Medium"
                                            {{ (isset($incident) && $incident->incident_severity == 'Medium' ? 'selected' : (old('incident_severity') == 'Medium' ? 'selected' : '')) }}>
                                            Medium</option>
                                        <option value="Low"
                                            {{ (isset($incident) && $incident->incident_severity == 'Low' ? 'selected' : (old('incident_severity') == 'Low' ? 'selected' : '')) }}>
                                            Low</option>
                                    </select>
                                    @error('incident_severity')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="incidentType" class="form-label required-field required">Incident
                                        Type</label>
                                    <select class="form-select" id="incident_type" name="incident_type" required>
                                        <option value="">Select type</option>
                                        <option value="Data Breach"
                                            {{ (isset($incident) && $incident->incident_type == 'Data Breach' ? 'selected' : (old('incident_type') == 'Data Breach' ? 'selected' : '')) }}>
                                            Data Breach</option>
                                        <option value="Major"
                                            {{ (isset($incident) && $incident->incident_type == 'Major' ? 'selected' : (old('incident_type') == 'Major' ? 'selected' : '')) }}>
                                            Major</option>
                                    </select>
                                    @error('incident_type')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="breachStatus" class="form-label required">Potential/Confirmed
                                        Breach</label>
                                    <select class="form-select" id="breach_status" name="breach_status" required>
                                        <option value="">Select status</option>
                                        <option value="Potential"
                                            {{ (isset($incident) && $incident->breach_status == 'Potential' ? 'selected' : (old('breach_status') == 'Potential' ? 'selected' : '')) }}>
                                            Potential</option>
                                        <option value="Confirmed"
                                            {{ (isset($incident) && $incident->breach_status == 'Confirmed' ? 'selected' : (old('breach_status') == 'Confirmed' ? 'selected' : '')) }}>
                                            Confirmed</option>
                                    </select>
                                    @error('breach_status')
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
function prevSection() {
    var url = "{{ route('user.process_management.im.create',$incident->id ?? '') }}"
    window.location.href = url;
}

function nextSection() {
    var url = "{{ route('user.process_management.im.createResponseContainment') }}"
    window.location.href = url;
}
</script>