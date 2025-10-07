<h5 class="mt-4">Audit Details</h5>
<table class="table table-bordered mt-2" id="auditTable">
    <thead>
        <tr>
            <th>Department</th>
            <th>Project/Process</th>
            <th>Audit Date</th>
            <th>Timing</th>
            <th>Auditor Inputs / Remarks</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @if(isset($auditData['audit_departments']) && !empty($auditData['audit_departments']))
        @foreach($auditData['audit_departments'] as $department)
        <tr id="DeptRow-{{$department['department_id']}}">
            <td>
                <input type="hidden" name="department_ids[]" value="{{$department['department_id']}}">{{$department['department']['name']}}
            </td>
            <td>
                <textarea class="form-control" minlength="30" placeholder="Enter Details..." rows="2" name="project[]">{{$department['project']}}</textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </td>
            <td>
                <input type="date" max="9999-12-31" onclick="this.showPicker()" class="form-control" name="audit_date[]" value="{{ isset($department['audit_date']) ? $department['audit_date'] : date('Y-m-d')}}" min="{{ date('Y-m-d') }}" />
            </td>
            <td>
                <input type=" time" class="form-control" name="from_audit_time[]" value="{{$department['from_audit_time']}}" /> to
                <input type="time" class="form-control" name="to_audit_time[]" value="{{$department['to_audit_time']}}" />
            </td>
            <td>
                <textarea class="form-control" minlength="30" rows="2" name="auditor_remarks[]" placeholder="Enter Details...">{{$department['auditor_remarks']}}</textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </td>
            <td>
                <select class="form-control" name="status[]">
                    <option value="Select">Select</option>
                    <option value="Scheduled" @if($department['status']=="Scheduled" ) selected @endif>Scheduled</option>
                    <option value="In-Progress" @if($department['status']=="In-Progress" ) selected @endif>In-Progress</option>
                    <option value="To Be Decided" @if($department['status']=="To Be Decided" ) selected @endif>To Be Decided</option>
                    <option value="Completed" @if($department['status']=="Completed" ) selected @endif>Completed</option>
                </select>
            </td>
        </tr>
        @endforeach
        @endif
    </tbody>
</table>