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
            <input type="hidden" name="page" value="{{ 'ClosureCreate' }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Closed By -->
                                <div class="col-md-4">
                                    <label for="closedBy" class="form-label required-field required">Closed By</label>
                                    <select class="form-select" id="closed_by" name="closed_by" required>
                                        <option value="">Select user/team</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user['id'] }}"
                                            {{ (isset($incident) && $incident->closed_by == $user['id']) ? 'selected' : (old('closed_by') == $user['id'] ? 'selected' : '') }}>
                                            {{ $user['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Closure Date/Time -->
                                <div class="col-md-4">
                                    <label for="closureDateTime" class="form-label required-field required">Closure
                                        Date/Time</label>
                                    <input type="datetime-local" class="form-control" id="closure_datetime"
                                        name="closure_datetime" required onclick="this.showPicker()"
                                        value="{{ isset($incident) && $incident->closure_datetime != '' ? date('Y-m-d\TH:i', strtotime($incident->closure_datetime)) : old('closure_datetime') }}"
                                        max="{{ now()->format('Y-m-d\TH:i') }}">
                                </div>

                                <!-- Closure Notes -->
                                <div class="col-md-4">
                                    <label for="closureNotes" class="form-label required">Closure Notes</label>
                                    <textarea class="form-control" id="closure_notes" required name="closure_notes"
                                        rows="3"
                                        placeholder="Any final comments or summaries (e.g., approval details, special circumstances)">{{ $incident->closure_notes ?? old('closure_notes') }}</textarea>
                                </div>

                                <!-- Verification Checklist -->
                                <!-- <div class="col-md-12">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="verify_resolution"
                                            name="verify_resolution" required
                                            {{ (isset($incident) && $incident->is_final == 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="verify_resolution">
                                            I confirm all resolution steps are completed and documented
                                        </label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="verify_stakeholders"
                                            name="verify_stakeholders" required
                                            {{ (isset($incident) && $incident->is_final == 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="verify_stakeholders">
                                            All relevant stakeholders have been notified
                                        </label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="verify_documents"
                                            name="verify_documents" required
                                            {{ (isset($incident) && $incident->is_final == 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="verify_documents">
                                            All documents are properly stored in the knowledge base
                                        </label>
                                    </div>
                                </div> -->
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
                                <button type="submit" class="btn btn-primary float-end">Save</button>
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
// Example dynamic field handling
document.getElementById('data_involved').addEventListener('change', function() {
    document.getElementById('impacted_data_description').disabled = !this.checked;
});

function prevSection() {
    var url = "{{ route('user.process_management.im.createPostIncidentAnalysisImprovement',$incident->id ?? '') }}"
    window.location.href = url;
}
</script>