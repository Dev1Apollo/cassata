<tr id="new-row">
    <td><span class="reference-number">{{$record_id}}</span>
        <input type="hidden" name="record_id[]" class="refNo" value="{{$record_id}}">
    </td>
    <td>
        <input type="date" max="9999-12-31" class="form-control" name="date_received[]" required @if(isset($dsardetail['date_received'])) value="{{$dsardetail['date_received']}}" @endif>
    </td>
    <td>
        <select class="form-control selectBox" name="department_id[]" required>
            <option value="">Select</option>
            @foreach($departments as $department)
            <option value="{{$department['id']}}" @if(isset($dsardetail['department_id']) && $dsardetail['department_id']==$department['id']) selected @endif>{{$department['name']}}</option>
            @endforeach
        </select>
    </td>
    <td>
        <select class="form-control selectBox" name="assigned_to[]" required>
            <option value="">Select</option>
            @foreach($users as $user)
            <option value="{{$user['id']}}" @if(isset($dsardetail['assigned_to']) && $dsardetail['assigned_to']==$user['id']) selected @endif>{{$user['name']}}</option>
            @endforeach
        </select>
    </td>
    <!-- <td>
        <input type="text" name="data_subject[]" class="form-control" placeholder="Enter Data Subject" required @if(isset($dsardetail['data_subject'])) value="{{$dsardetail['data_subject']}}" @endif>
    </td> -->

    <td>
        <textarea name="data_subject[]" class="form-control" placeholder="Enter Data Subject" required>@if(isset($dsardetail['data_subject'])) {{$dsardetail['data_subject']}} @endif</textarea>
    </td>
    <td>
        <select class="form-control selectBox" name="request_type[]" required>
            <option value="">Select</option>
            @foreach(masters('dsar_request_type') as $requestType)
            <option value="{{$requestType['value']}}" @if(isset($dsardetail['request_type']) && $dsardetail['request_type']==$requestType['value']) selected @endif>{{$requestType['value']}}</option>
            @endforeach
        </select>
    </td>
    <td>
        <select class="form-control selectBox" name="status[]" required>
            <option value="">Select</option>
            @foreach(masters('dsar_status') as $status)
            <option value="{{$status['value']}}" @if(isset($dsardetail['status']) && $dsardetail['status']==$status['value']) selected @endif>{{$status['value']}}</option>
            @endforeach
        </select>
    </td>
    <td>
        <select class="form-control selectBox" name="response_sent[]" required>
            <option value="">Select</option>
            @foreach(masters('dsar_response_sent') as $sent)
            <option value="{{$sent['value']}}" @if(isset($dsardetail['response_sent']) && $dsardetail['response_sent']==$sent['value']) selected @endif>{{$sent['value']}}</option>
            @endforeach
        </select>
    </td>

    <td>
        <textarea class="form-control" placeholder="Additional Notes" name="additional_notes[]" required>@if(isset($dsardetail['additional_notes'])) {{$dsardetail['additional_notes']}} @endif</textarea>
    </td>

    <!-- <td>
        <input type="text" class="form-control" placeholder="Additional Notes" name="additional_notes[]" @if(isset($dsardetail['additional_notes'])) value="{{$dsardetail['additional_notes']}}" @endif>
    </td> -->
    <!-- <td>
        <input type="text" class="form-control" placeholder="GRC/DPO Notes" name="grc_dpo_notes[]" required @if(isset($dsardetail['grc_dpo_notes'])) value="{{$dsardetail['grc_dpo_notes']}}" @endif>
    </td> -->

    <td>
        <textarea class="form-control" placeholder="GRC/DPO Notes" name="grc_dpo_notes[]" required>@if(isset($dsardetail['grc_dpo_notes'])) {{$dsardetail['grc_dpo_notes']}} @endif</textarea>
    </td>
</tr>