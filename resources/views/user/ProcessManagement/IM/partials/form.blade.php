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
                    <a href="{{ route('user.process_management.im.index') }}"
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
            <input type="hidden" name="page" value="{{ 'create' }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="incidentId" class="form-label">Incident ID</label>
                                    <input type="text" class="form-control" id="incident_id" name="incident_id"
                                        placeholder="Incident ID" value="{{ $incident_id ?? '' }}" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label for="ticketNumber" class="form-label required">Ticket Number</label>
                                    <input type="text" class="form-control" id="ticket_number" name="ticket_number"
                                        placeholder="Original ticket number from ticketing system"
                                        value="{{ $incident->ticket_number ?? old('ticket_number') }}" required>
                                    @error('ticket_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="reportedDateTime" class="form-label required-field required">Reported
                                        Date/Time</label>
                                    <input type="datetime-local" onclick="this.showPicker()" class="form-control"
                                        id="reported_datetime" name="reported_datetime"
                                        value="{{ isset($incident) ? date('Y-m-d\TH:i',strtotime($incident->reported_datetime)) : old('reported_datetime') }}"
                                        max="{{ now()->format('Y-m-d\TH:i') }}" required>
                                    <div class="form-text">Past dates allowed but not future dates</div>
                                    @error('reported_datetime')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="reportingSource" class="form-label required">Reporting Source</label>
                                    <input type="text" class="form-control" id="reporting_source"
                                        name="reporting_source" placeholder="How the event was reported"
                                        value="{{ $incident->reporting_source ?? old('reporting_source') }}" required>
                                    @error('reporting_source')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="reportedBy" class="form-label required-field required">Reported
                                        By</label>
                                    <select class="form-select" id="reported_by" name="reported_by" required>
                                        <option value="">Select user</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user['id'] }}"
                                            {{ (isset($incident) && $incident->reported_by == $user['id']) ? 'selected' : (old('reported_by') == $user['id'] ? 'selected' : '') }}>
                                            {{ $user['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('reported_by')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label for="initialDescription" class="form-label required-field required">Initial
                                        Description</label>
                                    <textarea class="form-control" id="initial_description" name="initial_description"
                                        rows="4" minlength="30" required
                                        placeholder="A brief summary of the event as initially observed (minimum 30 characters)">{{ $incident->initial_description ?? old('initial_description') }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                    @error('initial_description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="linkDocuments" class="form-label required">Link Documents</label>
                                    <select name="linkDocuments[]" id="linkDocuments" class="select2 w-100" multiple
                                        required>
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
                                    <div id="linkDocumentsError" class="invalid-feedback" style="display: none;">
                                        Please select at least one document
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary float-end">Next</button>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const linkDocuments = document.getElementById('linkDocuments');
    const linkDocumentsError = document.getElementById('linkDocumentsError');
    const documentSection = linkDocuments.closest('.col-md-12');

    // Initialize Select2 if not already initialized
    $(linkDocuments).select2({
        placeholder: "Please select documents",
        width: '100%'
    });

    form.addEventListener('submit', function(e) {
        // Check if any documents are selected
        const selectedOptions = $(linkDocuments).select2('data');

        if (selectedOptions.length === 0 || (selectedOptions.length === 1 && selectedOptions[0].id ===
                '')) {
            e.preventDefault();

            // Show error message
            linkDocumentsError.style.display = 'block';
            documentSection.classList.add('was-validated');

            // Add visual highlight effect
            documentSection.style.transition = 'all 0.3s';
            documentSection.style.boxShadow = '0 0 0 2px rgba(220, 53, 69, 0.5)';

            setTimeout(() => {
                documentSection.style.boxShadow = 'none';
            }, 1000);

            // Scroll to the section
            documentSection.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            // Focus on the select2
            $(linkDocuments).select2('open');
        }
    });

    // Clear error when selection changes
    $(linkDocuments).on('change', function() {
        const selectedOptions = $(this).select2('data');
        if (selectedOptions.length > 0 && !(selectedOptions.length === 1 && selectedOptions[0].id ===
                '')) {
            linkDocumentsError.style.display = 'none';
            documentSection.classList.remove('was-validated');
        }
    });
});
</script>