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
            <input type="hidden" name="page" value="{{ 'NotificationCommunicationCreate' }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Applicable Regulations -->
                                <div class="col-md-4">
                                    <label for="applicableRegulations" class="form-label required">Applicable
                                        Regulations</label>
                                    <textarea class="form-control" id="applicable_regulations"
                                        name="applicable_regulations" rows="3"
                                        placeholder="Identified regulations governing the breach"
                                        required>{{ $incident->applicable_regulations ?? old('applicable_regulations') }}</textarea>
                                </div>

                                <!-- Stakeholders Notified -->
                                <div class="col-md-4">
                                    <label for="stakeholdersNotified" class="form-label">Stakeholders Notified</label>
                                    <select class="form-select" id="stakeholders_notified" name="stakeholders_notified">
                                        <option value="">Select</option>
                                        <option value="Internal"
                                            {{ (isset($incident) && $incident->stakeholders_notified == 'Internal') ? 'selected' : (old('stakeholders_notified') == 'Internal' ? 'selected' : '') }}>
                                            Internal</option>
                                        <option value="External"
                                            {{ (isset($incident) && $incident->stakeholders_notified == 'External') ? 'selected' : (old('stakeholders_notified') == 'External' ? 'selected' : '') }}>
                                            External</option>
                                    </select>
                                </div>

                                <!-- Notify Regulator -->
                                <div class="col-md-4">
                                    <label class="form-label required">Notify Regulator/s</label>
                                    <select class="form-select" id="notify_regulator" required name="notify_regulator">
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->notify_regulator == 'Yes') ? 'selected' : (old('notify_regulator') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->notify_regulator == 'No') ? 'selected' : (old('notify_regulator') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>
                                </div>

                                <!-- Regulator Notification Details (shown when checkbox is checked) -->
                                <div class="col-md-12" id="regulatorNotificationSection" style="display: none;">
                                    <div class="card border mb-3">
                                        <div class="card-header bg-light">Regulator Notification Details</div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table" id="regulatorNotificationsTable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No.</th>
                                                            <th>Regulator Name</th>
                                                            <th>Notification Date/Time</th>
                                                            <th>Details</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(isset($incident) &&
                                                        $incident->regulatorNotifications)
                                                        @foreach(json_decode($incident->regulatorNotifications,
                                                        true) as $index => $notification)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>
                                                                <input type="hidden" name="index[]"
                                                                    value='{{ $index + 1}}' class="form-control"
                                                                    placeholder="Regulator name">
                                                                <input type="text" class="form-control"
                                                                    name="regulator_name[]"
                                                                    value="{{ $notification['regulator_name'] ?? '' }}"
                                                                    required>
                                                            </td>
                                                            <td>
                                                                <input type="datetime-local" class="form-control"
                                                                    name="notification_datetime[]"
                                                                    onclick="this.showPicker()"
                                                                    value="{{ isset($notification['notification_datetime']) ? date('Y-m-d\TH:i', strtotime($notification['notification_datetime'])) : '' }}"
                                                                    required>
                                                            </td>
                                                            <td>
                                                                <textarea class="form-control" rows="3"
                                                                    name="notification_details[]">{{ $notification['notification_details'] ?? '' }}</textarea>
                                                            </td>
                                                            <td>
                                                                <button type="button" class="btn btn-sm btn-danger"
                                                                    onclick="deleteRegulatorNotification(this)">
                                                                    Remove
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        @endif
                                                        <!-- Rows will be added dynamically -->
                                                    </tbody>
                                                </table>
                                                <button type="button" class="btn btn-sm btn-primary mt-2"
                                                    onclick="addRegulatorNotification()">
                                                    <i class="ti ti-plus"></i> Add Regulator Notification
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notify Data Owner -->
                                <div class="col-md-4">
                                    <label class="form-label">Notify Data Owner</label>
                                    <select class="form-select" id="notify_data_owner" name="notify_data_owner">
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->notify_data_owner == 'Yes') ? 'selected' : (old('notify_data_owner') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->notify_data_owner == 'No') ? 'selected' : (old('notify_data_owner') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>
                                </div>

                                <!-- Data Owner Notification Details (shown when checkbox is checked) -->
                                <div class="col-md-12" id="dataOwnerNotificationSection" style="display: none;">
                                    <div class="card border">
                                        <div class="card-header bg-light">Data Owner Notification Details</div>
                                        <div class="card-body">
                                            <textarea class="form-control" id="data_owner_notification_details"
                                                name="data_owner_notification_details" rows="4"
                                                placeholder="Date/time and details of notification to affected data owners">{{ $incident->data_owner_notification_details ?? old('data_owner_notification_details') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Communication Log -->
                                <div class="col-md-4">
                                    <label for="communicationLog" class="form-label required">Communication Log</label>
                                    <select class="form-select" id="communication_log" name="communication_log"
                                        required>
                                        <option value="">Select</option>
                                        <option value="Yes"
                                            {{ (isset($incident) && $incident->communication_log == 'Yes') ? 'selected' : (old('communication_log') == 'Yes' ? 'selected' : '') }}>
                                            Yes</option>
                                        <option value="No"
                                            {{ (isset($incident) && $incident->communication_log == 'No') ? 'selected' : (old('communication_log') == 'No' ? 'selected' : '') }}>
                                            No</option>
                                    </select>
                                    <!-- <textarea class="form-control" id="communicationLog" rows="5"
                                        placeholder="Record of all communications related to the breach"></textarea>
                                    <div class="form-text mt-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            onclick="addCommunicationLogEntry()">
                                            <i class="ti ti-clock"></i> Add Timestamped Entry
                                        </button>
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
// Example dynamic field handling

function prevSection() {
    var url = "{{ route('user.process_management.im.createResponseContainment',$incident->id ?? '') }}"
    window.location.href = url;
}

function nextSection() {
    var url = "{{ route('user.process_management.im.createResolutionRecovery') }}"
    window.location.href = url;
}
document.addEventListener('DOMContentLoaded', function() {
    // Initialize visibility based on current selection
    toggleRegulatorNotificationSection();

    // Add change event listener
    document.getElementById('notify_regulator').addEventListener('change', function() {
        toggleRegulatorNotificationSection();
    });
});

function toggleRegulatorNotificationSection() {
    const notifyRegulator = document.getElementById('notify_regulator');
    const section = document.getElementById('regulatorNotificationSection');
    const tableBody = document.getElementById('regulatorNotificationsTable').getElementsByTagName('tbody')[0];

    if (notifyRegulator.value === 'Yes') {
        section.style.display = 'block';

        // Add a default row if the table is empty and we're not editing existing data
        if (tableBody.rows.length === 0 && !document.querySelector('[name="regulator_name[]"]')) {
            addFirstRegulatorNotification();
        }
    } else {
        section.style.display = 'none';
    }
}

function addFirstRegulatorNotification() {
    const table = document.getElementById('regulatorNotificationsTable').getElementsByTagName('tbody')[0];
    const newRow = table.insertRow();

    newRow.innerHTML = `
        <td>1</td>
        <td>
            <input type="hidden" name="index[]" value='1' class="form-control">
            <input type="text" name="regulator_name[]" class="form-control" required placeholder="Regulator name">
        </td>
        <td>
            <input type="datetime-local" onclick="this.showPicker()" required name="notification_datetime[]" class="form-control" value="${new Date().toISOString().slice(0, 16)}">
        </td>
        <td>
            <textarea class="form-control" rows="3" name="notification_details[]" required placeholder="Details"></textarea>
        </td>
        <td>
            <!-- Empty cell for first row (no remove button) -->
        </td>
    `;
}

document.addEventListener('DOMContentLoaded', function() {
    var notify_regulator = document.getElementById('notify_regulator').value
    document.getElementById('regulatorNotificationSection').style.display = notify_regulator === 'Yes' ?
        'block' : 'none';

    // var notify_data_owner = document.getElementById('notify_data_owner').value
    // document.getElementById('dataOwnerNotificationSection').style.display = notify_data_owner === 'Yes' ?
    //     'block' : 'none';

    const notifyDataOwner = document.getElementById('notify_data_owner');
    const notificationSection = document.getElementById('dataOwnerNotificationSection');

    notificationSection.style.display = notifyDataOwner.value === 'Yes' ? 'block' : 'none';

    // Set required fields if "Yes" is already selected
    if (notifyDataOwner.value === 'Yes') {
        const notificationFields = notificationSection.querySelectorAll('input, textarea');
        notificationFields.forEach(field => {
            field.required = true;
        });
    }

});

document.getElementById('notify_regulator').addEventListener('change', function() {

    document.getElementById('regulatorNotificationSection').style.display =
        this.value === 'Yes' ? 'block' : 'none';
});

document.getElementById('notify_data_owner').addEventListener('change', function() {
    // document.getElementById('dataOwnerNotificationSection').style.display =
    //     this.value === 'Yes' ? 'block' : 'none';

    const notificationSection = document.getElementById('dataOwnerNotificationSection');
    notificationSection.style.display = this.value === 'Yes' ? 'block' : 'none';

    // Toggle required attribute based on selection
    const notificationFields = notificationSection.querySelectorAll('input, textarea');
    notificationFields.forEach(field => {
        field.required = this.value === 'Yes';
    });
});

// Add regulator notification row
function addRegulatorNotification() {
    const table = document.getElementById('regulatorNotificationsTable').getElementsByTagName('tbody')[0];
    const rowCount = table.rows.length;
    const newRow = table.insertRow();

    newRow.innerHTML = `
            <td>${rowCount + 1}</td>
            <td><input type="hidden" name="index[]" value='${rowCount + 1}' class="form-control" required placeholder="Regulator name">
            <input type="text" name="regulator_name[]" class="form-control" required placeholder="Regulator name"></td>
            <td><input type="datetime-local" onclick="this.showPicker()" required name="notification_datetime[]" class="form-control"></td>
            <td><textarea class="form-control" rows="3" name="notification_details[]" required placeholder="Details"></textarea></td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="deleteRegulatorNotification(this)">Remove</button></td>
        `;
}

// Delete regulator notification row
function deleteRegulatorNotification(button) {
    const row = button.closest('tr');
    row.parentNode.removeChild(row);
    // Update serial numbers
    const table = document.getElementById('regulatorNotificationsTable').getElementsByTagName('tbody')[0];
    Array.from(table.rows).forEach((row, index) => {
        row.cells[0].textContent = index + 1;
    });
}

// Add timestamped communication log entry
function addCommunicationLogEntry() {
    const textarea = document.getElementById('communicationLog');
    const now = new Date();
    const timestamp = now.toLocaleString();
    const currentPos = textarea.selectionStart;
    const currentValue = textarea.value;

    textarea.value = currentValue.substring(0, currentPos) +
        `\n[${timestamp}] ` +
        currentValue.substring(currentPos);

    // Set cursor position after the timestamp
    textarea.selectionStart = currentPos + timestamp.length + 3;
    textarea.selectionEnd = currentPos + timestamp.length + 3;
    textarea.focus();
}
</script>