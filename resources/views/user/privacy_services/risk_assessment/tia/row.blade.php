<tr id="new-row">
    <td class="text-center font-weight-bold">
        <span class="reference-number">{{$ref_no}}</span>
        <input type="hidden" name="ref_no[]" class="refNo" value="{{$ref_no}}">
    </td>
    <td>
        <input name="date[]" type="date" max="9999-12-31" class="form-control" @if(isset($riskdetail['date'])) value="{{$riskdetail['date']}}" @else value="{{ now()->format('Y-m-d') }}" @endif>
    </td>
    <td>
        <textarea class="form-control" name="description_of_data_transfer[]" placeholder="Brief description of the data being transferred and the purpose." rows="2" required>@if(isset($riskdetail['description_of_data_transfer'])){{$riskdetail['description_of_data_transfer']}}@endif</textarea>
    </td>
    <td>
        <textarea class="form-control" name="recipient_organization[]" placeholder="Name of the organization receiving the data." rows="2" required>@if(isset($riskdetail['recipient_organization'])){{$riskdetail['recipient_organization']}}@endif</textarea>
    </td>
    <td>
        <textarea class="form-control" name="data_categories_shared[]" placeholder="Specific categories of personal data being shared (e.g., name, address, contact information)." rows="2" required>@if(isset($riskdetail['data_categories_shared'])){{$riskdetail['data_categories_shared']}}@endif</textarea>
    </td>
    <td>
        <textarea class="form-control" name="purpose_of_sharing[]" placeholder="Explain the legitimate reason for sharing the data." rows="2" required>@if(isset($riskdetail['purpose_of_sharing'])){{$riskdetail['purpose_of_sharing']}}@endif</textarea>
    </td>
    <td>
        <textarea class="form-control" name="notification_procedures[]" placeholder="Describe the methods used to notify individuals whose data is being shared (e.g., privacy policy, contractual clauses)." rows="2" required>@if(isset($riskdetail['notification_procedures'])){{$riskdetail['notification_procedures']}}@endif</textarea>
    </td>
    <td>
        <textarea class="form-control" name="destruction_request_procedures[]" placeholder="Outline the process for requesting the receiving organization to destroy the data when it's no longer required (e.g., defined timeframe in the agreement)." rows="2" required>@if(isset($riskdetail['destruction_request_procedures'])){{$riskdetail['destruction_request_procedures']}}@endif</textarea>
    </td>
    <td>
        <textarea class="form-control" name="notes[]" placeholder="Include any additional considerations or specific details about the transfer." rows="2" required>@if(isset($riskdetail['notes'])){{$riskdetail['notes']}}@endif</textarea>
    </td>
    <td class="text-center"></td>
</tr>