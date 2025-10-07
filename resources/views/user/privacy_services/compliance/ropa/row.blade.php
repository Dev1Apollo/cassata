<tr id="new-row">
    <td class="text-center font-weight-bold">
        <span class="reference-number">{{$record_id}}</span>
        <input type="hidden" name="record_id[]" class="refNo" value="{{$record_id}}">
    </td>
    <td>
    <textarea name="activity_name[]" class="form-control" placeholder="Enter Activity" required>@if(isset($ropadetail['activity_name'])) {{$ropadetail['activity_name']}} @endif</textarea>
</td>
<td>
    <textarea name="data_controller[]" class="form-control" placeholder="Enter Controller" required>@if(isset($ropadetail['data_controller'])) {{$ropadetail['data_controller']}} @endif</textarea>
</td>
<td>
    <textarea name="data_processor[]" class="form-control" placeholder="Enter Processor" required>@if(isset($ropadetail['data_processor'])) {{$ropadetail['data_processor']}} @endif</textarea>
</td>
<td>
    <textarea name="purpose_of_processing[]" class="form-control" placeholder="Enter Purpose" required>@if(isset($ropadetail['purpose_of_processing'])) {{$ropadetail['purpose_of_processing']}} @endif</textarea>
</td>
<td>
    <textarea name="category_of_data_subject[]" class="form-control" placeholder="Enter Subjects" required>@if(isset($ropadetail['category_of_data_subject'])) {{$ropadetail['category_of_data_subject']}} @endif</textarea>
</td>
<td>
    <textarea name="personal_data_categories[]" class="form-control" placeholder="Enter Data Categories" required>@if(isset($ropadetail['personal_data_categories'])) {{$ropadetail['personal_data_categories']}} @endif</textarea>
</td>
<td>
    <textarea name="retention_period[]" class="form-control" placeholder="Enter Period" required>@if(isset($ropadetail['retention_period'])) {{$ropadetail['retention_period']}} @endif</textarea>
</td>
<td>
    <textarea name="security_measures[]" class="form-control" placeholder="Enter Measures" required>@if(isset($ropadetail['security_measures'])) {{$ropadetail['security_measures']}} @endif</textarea>
</td>
    <td class="text-center">
        <!-- <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button> -->
    </td>
</tr>